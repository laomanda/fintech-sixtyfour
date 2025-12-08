<?php

namespace App\Events;

use App\Models\Transaction;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TransactionCreated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $transaction;

    public function __construct(Transaction $transaction)
    {
        $this->transaction = $transaction;
    }

    public function broadcastOn()
    {
        return new Channel('transactions');
    }

    public function broadcastWith()
    {
        return [
            'id' => $this->transaction->id,
            'kode_transaksi' => $this->transaction->kode_transaksi,
            'total' => $this->transaction->total,
            'metode_pembayaran' => $this->transaction->metode_pembayaran,
            'order_status' => $this->transaction->order_status,
            'payment_status' => $this->transaction->payment_status,
            'created_at' => $this->transaction->created_at->toDateTimeString(),
        ];
    }
}
