<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Services\ReportService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RealtimeController extends Controller
{
    public function __construct(
        protected ReportService $reportService
    ) {}

    /**
     * Endpoint Sinkronisasi Real-Time Cepat (Lightweight Polling / Auto-refresh)
     * Mobile mengirim ?last_transaction_id=X
     * Server langsung menjawab apakah ada transaksi baru dan angka KPI terbaru
     */
    public function sync(Request $request): JsonResponse
    {
        $today = Carbon::today('Asia/Jakarta')->toDateString();
        $clientLastId = (int) ($request->query('last_transaction_id') ?? 0);

        // Ambil transaksi terakhir hari ini
        $latestTrx = Transaction::where('status', 'completed')
            ->whereDate('transaction_date', $today)
            ->orderBy('id', 'desc')
            ->first();

        $latestId = $latestTrx ? $latestTrx->id : 0;
        $hasUpdates = ($latestId > $clientLastId);

        $kpis = $this->reportService->getDashboardKpis();

        $newTransactions = [];
        if ($hasUpdates && $clientLastId > 0) {
            $newTransactions = Transaction::where('status', 'completed')
                ->whereDate('transaction_date', $today)
                ->where('id', '>', $clientLastId)
                ->with(['cashier:id,name', 'items'])
                ->orderBy('id', 'asc')
                ->get();
        }

        return response()->json([
            'success' => true,
            'has_updates' => $hasUpdates,
            'latest_transaction_id' => $latestId,
            'server_timestamp' => now('Asia/Jakarta')->timestamp,
            'kpis' => [
                'today_transactions_count' => (int) $kpis['transactions_today'],
                'today_income' => (float) $kpis['revenue_today'],
                'today_expense' => (float) $kpis['expenses_today'],
                'net_profit' => (float) $kpis['simple_net_profit_today'],
            ],
            'new_transactions' => $newTransactions,
        ]);
    }

    /**
     * Server-Sent Events (SSE) Stream untuk koneksi real-time terus menerus
     * Mobile / Web mendengarkan aliran data HTTP Stream tanpa WebSocket server tambahan
     */
    public function stream(Request $request): StreamedResponse
    {
        $response = new StreamedResponse(function () use ($request) {
            $today = Carbon::today('Asia/Jakarta')->toDateString();
            $clientLastId = (int) ($request->query('last_id') ?? 0);
            $lastSentId = $clientLastId;

            // Non-blocking output stream
            if (ob_get_level()) {
                ob_end_clean();
            }

            // Kirim handshake awal
            $kpis = $this->reportService->getDashboardKpis();
            echo "event: connected\n";
            echo "data: " . json_encode([
                'status' => 'connected',
                'message' => 'Real-time SSE channel active',
                'kpis' => $kpis,
                'server_time' => now('Asia/Jakarta')->toIso8601String(),
            ]) . "\n\n";
            flush();

            $maxCycles = 25; // Jalankan stream ~50 detik lalu biarkan client reconnect otomatis
            for ($cycle = 0; $cycle < $maxCycles; $cycle++) {
                if (connection_aborted()) {
                    break;
                }

                // Cek apakah ada transaksi baru
                $latestTrx = Transaction::where('status', 'completed')
                    ->whereDate('transaction_date', $today)
                    ->with(['cashier:id,name', 'items'])
                    ->orderBy('id', 'desc')
                    ->first();

                if ($latestTrx && $latestTrx->id > $lastSentId) {
                    $lastSentId = $latestTrx->id;
                    $updatedKpis = $this->reportService->getDashboardKpis();

                    echo "event: transaction.created\n";
                    echo "data: " . json_encode([
                        'event' => 'transaction.created',
                        'timestamp' => now('Asia/Jakarta')->toIso8601String(),
                        'transaction' => [
                            'id' => $latestTrx->id,
                            'transaction_number' => $latestTrx->transaction_number,
                            'customer_name' => $latestTrx->customer_name ?? 'Pelanggan',
                            'total' => (float) $latestTrx->total,
                            'payment_method' => $latestTrx->payment_method?->value ?? $latestTrx->payment_method,
                            'transaction_time' => $latestTrx->transaction_time,
                        ],
                        'kpis' => [
                            'today_transactions_count' => (int) $updatedKpis['transactions_today'],
                            'today_income' => (float) $updatedKpis['revenue_today'],
                            'today_expense' => (float) $updatedKpis['expenses_today'],
                            'net_profit' => (float) $updatedKpis['simple_net_profit_today'],
                        ],
                    ]) . "\n\n";
                    flush();
                } else {
                    // Kirim keepalive heartbeat
                    echo ": keepalive\n\n";
                    flush();
                }

                sleep(2);
            }
        });

        $response->headers->set('Content-Type', 'text/event-stream');
        $response->headers->set('Cache-Control', 'no-cache, no-transform');
        $response->headers->set('Connection', 'keep-alive');
        $response->headers->set('X-Accel-Buffering', 'no'); // Bypass Nginx proxy buffering

        return $response;
    }
}
