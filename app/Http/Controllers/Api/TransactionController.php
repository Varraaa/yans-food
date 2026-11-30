<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Services\PosCheckoutService;
use App\Services\ReceiptService;
use App\Services\ReportService;
use App\Services\TransactionService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function __construct(
        protected TransactionService $transactionService,
        protected PosCheckoutService $posService,
        protected ReceiptService $receiptService,
        protected ReportService $reportService
    ) {}

    /**
     * Daftar seluruh transaksi dengan pagination & filter
     */
    public function index(Request $request): JsonResponse
    {
        $query = Transaction::query()
            ->with(['cashier:id,name', 'items'])
            ->orderBy('transaction_date', 'desc')
            ->orderBy('transaction_time', 'desc')
            ->orderBy('id', 'desc');

        if ($request->filled('date')) {
            $query->whereDate('transaction_date', $request->date);
        } elseif ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('transaction_date', [$request->start_date, $request->end_date]);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', strtoupper($request->payment_method));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('transaction_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%");
            });
        }

        $perPage = min((int) ($request->per_page ?? 20), 100);
        $transactions = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $transactions->items(),
            'meta' => [
                'current_page' => $transactions->currentPage(),
                'last_page' => $transactions->lastPage(),
                'per_page' => $transactions->perPage(),
                'total' => $transactions->total(),
            ],
        ]);
    }

    /**
     * Mengambil daftar seluruh transaksi yang terjadi HARI INI
     */
    public function today(Request $request): JsonResponse
    {
        $today = Carbon::today('Asia/Jakarta')->toDateString();

        $transactions = Transaction::query()
            ->where('status', 'completed')
            ->whereDate('transaction_date', $today)
            ->with(['cashier:id,name', 'items'])
            ->orderBy('transaction_time', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        $kpis = $this->reportService->getDashboardKpis();

        return response()->json([
            'success' => true,
            'today_date' => $today,
            'count' => $transactions->count(),
            'total_income' => (float) $transactions->sum('total'),
            'kpis' => [
                'today_transactions_count' => (int) $kpis['transactions_today'],
                'today_income' => (float) $kpis['revenue_today'],
                'today_expense' => (float) $kpis['expenses_today'],
                'net_profit' => (float) $kpis['simple_net_profit_today'],
            ],
            'data' => $transactions,
        ]);
    }

    /**
     * Detail transaksi tertentu beserta struk
     */
    public function show(int $id): JsonResponse
    {
        $transaction = Transaction::with(['cashier:id,name', 'items'])->find($id);

        if (! $transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi tidak ditemukan.',
            ], 404);
        }

        $receipt = $this->receiptService->generateCustomerReceipt($transaction);

        return response()->json([
            'success' => true,
            'transaction' => $transaction,
            'receipt' => $receipt,
        ]);
    }

    /**
     * Membuat transaksi baru dari POS Kasir Mobile
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.variant' => ['nullable', 'string'],
            'payment_method' => ['required', 'string', 'in:CASH,QRIS'],
            'amount_paid' => ['required', 'numeric', 'min:0'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'customer_name' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $cashierId = Auth::id() ?? 1;

            $transaction = $this->transactionService->createTransaction(
                items: $validated['items'],
                amountPaid: (float) $validated['amount_paid'],
                cashierId: $cashierId,
                discount: (float) ($validated['discount'] ?? 0),
                paymentMethod: $validated['payment_method'],
                customerName: $validated['customer_name'] ?? null
            );

            $receipt = $this->receiptService->generateCustomerReceipt($transaction);
            $kpis = $this->reportService->getDashboardKpis();

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil dibuat dan disinkronkan.',
                'transaction' => $transaction,
                'receipt' => $receipt,
                'kpis' => [
                    'today_transactions_count' => (int) $kpis['transactions_today'],
                    'today_income' => (float) $kpis['revenue_today'],
                    'today_expense' => (float) $kpis['expenses_today'],
                    'net_profit' => (float) $kpis['simple_net_profit_today'],
                ],
            ], 201);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
