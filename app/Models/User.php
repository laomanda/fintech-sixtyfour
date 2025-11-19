<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nama',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // === Relasi ===

    // Stok movement yang dibuat user ini
    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class, 'dibuat_oleh');
    }

    // Cart yang dimiliki user ini (kalau dipakai)
    public function carts()
    {
        return $this->hasMany(Cart::class, 'user_id');
    }

    // Transaksi yang diproses user ini sebagai kasir
    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'kasir_id');
    }

    // Log aktivitas
    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class, 'user_id');
    }

    // Helper cek role
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isKasir(): bool
    {
        return $this->role === 'kasir';
    }
}
