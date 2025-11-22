<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Tampilkan form login.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Proses login.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $user = $request->user();

            ActivityLog::create([
                'user_id'    => $user->id,
                'aksi'       => 'login',
                'deskripsi'  => 'User login ke sistem',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard')
                    ->with('success', 'Selamat datang, ' . $user->name . '!');
            }

            if ($user->role === 'kasir') {
                return redirect()->route('kasir.dashboard')
                    ->with('success', 'Selamat datang, ' . $user->name . '!');
            }

            return redirect()->route('home')
                ->with('success', 'Selamat datang, ' . $user->name . '!');
        }

        return back()
            ->withErrors([
                'email' => 'Email atau password salah.',
            ])
            ->with('error', 'Email atau password yang Anda masukkan salah.')
            ->withInput();
    }

    /**
     * Proses logout.
     */
    public function logout(Request $request)
    {
        $user = $request->user();

        if ($user) {
            ActivityLog::create([
                'user_id'    => $user->id,
                'aksi'       => 'logout',
                'deskripsi'  => 'User logout dari sistem',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Berhasil logout.');
    }
}
