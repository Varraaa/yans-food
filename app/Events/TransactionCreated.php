<?php

namespace App\Events;

use App\Models\Transaction;
use App\Services\ReportService;
use Carbon\Carbon;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TransactionCreated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Transaction $transaction;
    public array $kpis;

    /**
     * Create a new event instance.
     */
    public function __construct(Transaction $transaction)
    {
        $this->transaction = $transaction->loadMissing(['items', 'cashier']);
        
        // Hitung KPI terbaru hari ini untuk sinkronisasi instan ke mobile & web
        try {
            $reportService = app(ReportService::class);
            $this->kpis = $reportService->getDashboardKpis();
        } catch (\Throwable $e) {
            $this->kpis = [
                'revenue_today' => (float) Transaction::where('status', 'completed')
                    ->whereDate('transaction_date', Carbon::today()->toDateString())
                    ->sum('total'),
                'transactions_today' => Transaction::where('status', 'completed')
                    ->whereDate('transaction_date', Carbon::today()->toDateString())
                    ->count(),
            ];
        }
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('transactions'),
            new Channel('dashboard'),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'transaction.created';
    }

    /**
     * Get the data to broadcast.
     *
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'event' => 'transaction.created',
            'timestamp' => now('Asia/Jakarta')->toIso8601String(),
            'transaction' => [
                'id' => $this->transaction->id,
                'transaction_number' => $this->transaction->transaction_number,
                'customer_name' => $this->transaction->customer_name ?? 'Pelanggan',
                'subtotal' => (float) $this->transaction->subtotal,
                'discount' => (float) $this->transaction->discount,
                'total' => (float) $this->transaction->total,
                'payment_method' => $this->transaction->payment_method?->value ?? $this->transaction->payment_method,
                'amount_paid' => (float) $this->transaction->amount_paid,
                'change' => (float) $this->transaction->change,
                'transaction_date' => $this->transaction->transaction_date?->format('Y-m-d'),
                'transaction_time' => $this->transaction->transaction_time,
                'items_count' => $this->transaction->items->sum('quantity'),
                'cashier_name' => $this->transaction->cashier?->name ?? 'Kasir',
            ],
            'kpis' => $this->kpis,
        ];
    }
}
