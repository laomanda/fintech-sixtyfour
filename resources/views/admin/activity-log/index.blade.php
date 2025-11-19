@extends('layouts.app')

@section('title', 'Activity Logs | Kantin donaTea')
@section('page-title', 'Activity Logs')
@section('page-subtitle', 'Audit trail semua aksi penting')

@section('content')
    <div class="rounded-3xl border border-latte-200 bg-white p-6 shadow-soft space-y-4">
        <div class="overflow-x-auto rounded-2xl border border-latte-200">
            <table class="min-w-full divide-y divide-latte-200 text-sm">
                <thead class="bg-latte-50 text-xs uppercase tracking-[0.2em] text-cocoa-400">
                <tr>
                    <th class="px-4 py-3 text-left">Waktu</th>
                    <th class="px-4 py-3 text-left">User</th>
                    <th class="px-4 py-3 text-left">Aksi</th>
                    <th class="px-4 py-3 text-left">Detail</th>
                    <th class="px-4 py-3 text-left">IP</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-latte-100 text-cocoa-600">
                @foreach($logs as $log)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-semibold">{{ $log->created_at->format('d M Y H:i') }}</p>
                            <p class="text-xs text-cocoa-400">{{ $log->created_at->diffForHumans() }}</p>
                        </td>
                        <td class="px-4 py-3">
                            {{ $log->user->nama ?? 'Guest' }}
                        </td>
                        <td class="px-4 py-3">
                            <span class="rounded-full bg-latte-100 px-3 py-1 text-xs font-semibold text-cocoa-600">
                                {{ $log->aksi }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-cocoa-500">
                            {{ $log->deskripsi }}
                        </td>
                        <td class="px-4 py-3 text-xs text-cocoa-400">
                            {{ $log->ip_address }}
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div>
            {{ $logs->links() }}
        </div>
    </div>
@endsection

