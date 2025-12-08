<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        $items = Gallery::orderBy('urutan')->paginate(20);

        return view('admin.galeri.index', compact('items'));
    }

    public function create()
    {
        return view('admin.galeri.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul'             => ['required', 'string', 'max:255'],
            'deskripsi_singkat' => ['nullable', 'string', 'max:255'],
            'gambar'            => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'tipe'              => ['nullable', 'string', 'max:50'],
            'is_active'         => ['required', 'boolean'],
            'urutan'            => ['nullable', 'integer', 'min:0', 'unique:galleries,urutan'],
        ]);

        $path = $request->file('gambar')->store('gallery', 'public');

        $gallery = Gallery::create([
            'judul'             => $data['judul'],
            'deskripsi_singkat' => $data['deskripsi_singkat'] ?? null,
            'gambar'            => 'storage/' . $path,
            'tipe'              => $data['tipe'] ?? null,
            'is_active'         => $data['is_active'],
            'urutan'            => $data['urutan'] ?? 0,
        ]);

        // Activity log
        ActivityLog::create([
            'user_id'    => $request->user()->id ?? null,
            'aksi'       => 'galeri_create',
            'deskripsi'  => 'Menambahkan item galeri: ' . $gallery->judul,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Item galeri berhasil ditambahkan.');
    }

    public function edit(Gallery $gallery)
    {
        return view('admin.galeri.edit', ['item' => $gallery]);
    }

    public function update(Request $request, Gallery $gallery)
    {
        $data = $request->validate([
            'judul'             => ['required', 'string', 'max:255'],
            'deskripsi_singkat' => ['nullable', 'string', 'max:255'],
            'gambar'            => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'tipe'              => ['nullable', 'string', 'max:50'],
            'is_active'         => ['required', 'boolean'],
            'urutan'            => ['nullable', 'integer', 'min:0', 'unique:galleries,urutan'],
        ]);

        $updateData = [
            'judul'             => $data['judul'],
            'deskripsi_singkat' => $data['deskripsi_singkat'] ?? null,
            'tipe'              => $data['tipe'] ?? null,
            'is_active'         => $data['is_active'],
            'urutan'            => $data['urutan'] ?? 0,
        ];

        if (!empty($data['gambar'])) {
            if ($gallery->gambar && str_starts_with($gallery->gambar, 'storage/')) {
                $relativePath = str_replace('storage/', '', $gallery->gambar);
                Storage::disk('public')->delete($relativePath);
            }

            $path = $request->file('gambar')->store('gallery', 'public');
            $updateData['gambar'] = 'storage/' . $path;
        }

        $gallery->update($updateData);

        // Activity log
        ActivityLog::create([
            'user_id'    => $request->user()->id ?? null,
            'aksi'       => 'galeri_update',
            'deskripsi'  => 'Mengubah item galeri: ' . $gallery->judul,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Item galeri berhasil diperbarui.');
    }

    public function destroy(Request $request, Gallery $gallery)
    {
        $judul = $gallery->judul;

        if ($gallery->gambar && str_starts_with($gallery->gambar, 'storage/')) {
            $relativePath = str_replace('storage/', '', $gallery->gambar);
            Storage::disk('public')->delete($relativePath);
        }

        $gallery->delete();

        // Activity log
        ActivityLog::create([
            'user_id'    => $request->user()->id ?? null,
            'aksi'       => 'galeri_delete',
            'deskripsi'  => 'Menghapus item galeri: ' . $judul,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Item galeri berhasil dihapus.');
    }
}
