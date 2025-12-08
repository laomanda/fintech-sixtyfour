<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use App\Models\ActivityLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Set default timezone untuk Carbon ke Asia/Jakarta
        Carbon::setLocale(config('app.locale'));
        date_default_timezone_set(config('app.timezone'));
        
        View::composer('layouts.app', function ($view) {
            $user = auth()->user();
            
            if (!$user) {
                $view->with([
                    'headerNotifications' => collect(),
                    'unreadNotificationCount' => 0,
                ]);
                return;
            }
            
            // Ambil notifikasi terbaru (10 terakhir)
            // Untuk admin: semua notifikasi
            // Untuk kasir: notifikasi yang relevan (transaksi, cart, dll)
            $query = ActivityLog::with('user')
                ->latest()
                ->take(10);
            
            // Filter berdasarkan role jika diperlukan
            if ($user->role === 'kasir') {
                // Kasir melihat notifikasi mereka sendiri atau yang relevan
                $query->where(function($q) use ($user) {
                    $q->where('user_id', $user->id)
                      ->orWhereIn('aksi', [
                          'kasir_cart_add', 
                          'kasir_cart_update', 
                          'kasir_cart_remove',
                          'kasir_transaksi_create',
                          'kasir_payment_confirm'
                      ]);
                });
            }
            
            $notifications = $query->get();
            
            // Hitung notifikasi yang belum dibaca (dalam 24 jam terakhir)
            $unreadCount = $notifications->filter(function($notif) {
                return $notif->created_at->isAfter(now()->subDay());
            })->count();
            
            $view->with([
                'headerNotifications' => $notifications,
                'unreadNotificationCount' => $unreadCount,
            ]);
        });

        if (str_contains(request()->getHost(), 'ngrok-free.app')) {
            URL::forceScheme('https');
        }
    }
}
