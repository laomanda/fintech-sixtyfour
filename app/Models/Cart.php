<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'session_id',
        'status',
    ];

    // Cart milik user (kalau ada)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Item di dalam cart
    public function items()
    {
        return $this->hasMany(CartItem::class, 'cart_id');
    }

    // Total helper (opsional)
    public function getTotalAttribute()
    {
        return $this->items->sum('subtotal');
    }
}
