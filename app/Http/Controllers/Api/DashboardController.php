<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use App\Services\ReportService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        protected ReportService $reportService
    ) {}

    /**
     * Mengambil ringkasan data KPI Dashboard dan status transaksi hari ini secara real-time
     */
    public function index(Request $request): JsonResponse
    {
        $today = Carbon::today('Asia/Jakarta')->toDateString();
        $kpis = $this->reportService->getDashboardKpis();

        // 10 transaksi terbaru hari ini
        $recentTransactions = Transaction::query()
            ->where('status', 'completed')
            ->whereDate('transaction_date', $today)
            ->with(['cashier:id,name', 'items'])
            ->orderBy('transaction_time', 'desc')
            ->orderBy('id', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($trx) {
                return [
                    'id' => $trx->id,
                    'transaction_number' => $trx->transaction_number,
                    'customer_name' => $trx->customer_name ?? 'Pelanggan',
                    'subtotal' => (float) $trx->subtotal,
                    'discount' => (float) $trx->discount,
                    'total' => (float) $trx->total,
                    'payment_method' => $trx->payment_method?->value ?? $trx->payment_method,
                    'amount_paid' => (float) $trx->amount_paid,
                    'change' => (float) $trx->change,
                    'transaction_date' => $trx->transaction_date?->format('Y-m-d'),
                    'transaction_time' => $trx->transaction_time,
                    'items_count' => $trx->items->sum('quantity'),
                    'cashier_name' => $trx->cashier?->name ?? 'Kasir',
                ];
            });

        // Produk dengan stok menipis (<= 10)
        $lowStockProducts = Product::query()
            ->where('stock', '<=', 10)
            ->orderBy('stock', 'asc')
            ->limit(5)
            ->get(['id', 'name', 'stock', 'price', 'status']);

        return response()->json([
            'success' => true,
            'server_time' => now('Asia/Jakarta')->toIso8601String(),
            'today_date' => $today,
            'kpis' => [
                'today_income' => (float) $kpis['revenue_today'],
                'today_transactions_count' => (int) $kpis['transactions_today'],
                'today_expense' => (float) $kpis['expenses_today'],
                'net_profit' => (float) $kpis['simple_net_profit_today'],
                'total_products' => (int) $kpis['total_products'],
                'low_stock_count' => (int) $kpis['low_stock_count'],
            ],
            'recent_transactions' => $recentTransactions,
            'low_stock_products' => $lowStockProducts,
        ]);
    }
}
