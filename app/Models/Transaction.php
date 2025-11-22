<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_transaksi',
        'kasir_id',
        'customer_nama',
        'customer_no_hp',
        'total',
        'metode_pembayaran',
        'status',
        'payment_status',
        'order_status',
        'payment_status',
    ];

    protected $casts = [
        'total' => 'integer',
    ];

    // Kasir yang memproses transaksi
    public function kasir()
    {
        return $this->belongsTo(User::class, 'kasir_id');
    }

    // Item dalam transaksi
    public function items()
    {
        return $this->hasMany(TransactionItem::class, 'transaction_id');
    }
}
