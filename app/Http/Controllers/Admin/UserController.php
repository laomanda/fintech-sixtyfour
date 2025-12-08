<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * List semua user.
     */
    public function index(Request $request)
    {
        $query = User::query();

        // Filter berdasarkan role
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // Pencarian
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('nama')->paginate(15);

        // Statistik
        $totalUsers = User::count();
        $totalAdmin = User::where('role', 'admin')->count();
        $totalKasir = User::where('role', 'kasir')->count();

        return view('admin.user.index', [
            'users' => $users,
            'totalUsers' => $totalUsers,
            'totalAdmin' => $totalAdmin,
            'totalKasir' => $totalKasir,
            'role' => $request->role,
            'q' => $request->q,
        ]);
    }

    /**
     * Form tambah user baru.
     */
    public function create()
    {
        return view('admin.user.create');
    }

    /**
     * Simpan user baru.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'role' => ['required', 'in:admin,kasir'],
        ]);

        $user = User::create([
            'nama' => $data['nama'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
        ]);

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'aksi' => 'buat_user',
            'deskripsi' => 'Admin membuat user baru: ' . $user->nama . ' (' . $user->email . ')',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.user.index')
            ->with('success', 'User berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail user.
     */
    public function show(User $user)
    {
        $user->load(['transactions', 'activityLogs']);
        
        return view('admin.user.show', [
            'user' => $user,
        ]);
    }

    /**
     * Form edit user.
     */
    public function edit(User $user)
    {
        return view('admin.user.edit', [
            'user' => $user,
        ]);
    }

    /**
     * Update user.
     */
    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
            'role' => ['required', 'in:admin,kasir'],
        ]);

        $updateData = [
            'nama' => $data['nama'],
            'email' => $data['email'],
            'role' => $data['role'],
        ];

        // Update password hanya jika diisi
        if (!empty($data['password'])) {
            $updateData['password'] = Hash::make($data['password']);
        }

        $user->update($updateData);

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'aksi' => 'update_user',
            'deskripsi' => 'Admin mengupdate user: ' . $user->nama . ' (' . $user->email . ')',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.user.index')
            ->with('success', 'User berhasil diupdate.');
    }

    /**
     * Hapus user.
     */
    public function destroy(Request $request, User $user)
    {
        // Cegah hapus user sendiri
        if ($user->id === $request->user()->id) {
            return redirect()->back()
                ->with('error', 'Tidak dapat menghapus akun sendiri.');
        }

        // Cek apakah user memiliki transaksi atau data terkait
        $hasTransactions = $user->transactions()->exists();
        $hasActivityLogs = $user->activityLogs()->exists();

        if ($hasTransactions || $hasActivityLogs) {
            return redirect()->back()
                ->with('error', 'Tidak dapat menghapus user yang memiliki transaksi atau aktivitas terkait.');
        }

        $userName = $user->nama;
        $userEmail = $user->email;

        $user->delete();

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'aksi' => 'hapus_user',
            'deskripsi' => 'Admin menghapus user: ' . $userName . ' (' . $userEmail . ')',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.user.index')
            ->with('success', 'User berhasil dihapus.');
    }
}

