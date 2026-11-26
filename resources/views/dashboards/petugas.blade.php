@extends('layouts.app')

@section('title', 'Dashboard Petugas')

@section('content')
    <div class="mb-8">
        <span
            class="inline-flex items-center gap-2 rounded-full border border-cyan-400/30 bg-cyan-500/10 px-3 py-1 text-xs font-semibold text-cyan-300 mb-2">
            <i class="fa-solid fa-ticket"></i> Dashboard Petugas Lapangan
        </span>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-white">Monitoring Kuota & Tiket Masuk</h1>
        <p class="text-sm text-slate-400 mt-1">Pantau sisa kuota kategori Reguler, VIP, dan VVIP serta daftar tiket pesanan
            pembeli.</p>
    </div>

    <div class="rounded-2xl border border-blue-800/60 bg-navy-900/90 p-6 mb-8">
        <h2 class="text-lg font-bold text-white mb-4">Sisa Kuota per Kategori Tiket</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-blue-900/70 text-xs uppercase text-slate-400">
                    <tr>
                        <th class="py-3 pr-4">Konser</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4">Total Kuota</th>
                        <th class="py-3 pl-4">Sisa Kuota</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-blue-900/40">
                    @forelse ($categories as $category)
                        <tr>
                            <td class="py-3 pr-4 font-semibold text-white">{{ $category->concert?->title ?? '-' }}</td>
                            <td class="py-3 px-4 text-blue-300 font-semibold">{{ $category->name }}</td>
                            <td class="py-3 px-4 text-slate-300">{{ $category->total_quota }}</td>
                            <td class="py-3 pl-4 font-bold text-emerald-300">{{ $category->available_quota }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-6 text-center text-slate-400">Belum ada data kuota kategori tiket.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="rounded-2xl border border-blue-800/60 bg-navy-900/90 p-6">
        <h2 class="text-lg font-bold text-white mb-4">Pesanan Tiket Terbaru</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-blue-900/70 text-xs uppercase text-slate-400">
                    <tr>
                        <th class="py-3 pr-4">Pembeli</th>
                        <th class="py-3 px-4">Konser</th>
                        <th class="py-3 px-4">Tier</th>
                        <th class="py-3 pl-4">Jumlah</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-blue-900/40">
                    @forelse ($bookings as $booking)
                        <tr>
                            <td class="py-3 pr-4 font-medium text-white">{{ $booking->user?->name ?? '-' }}</td>
                            <td class="py-3 px-4 text-slate-300">{{ $booking->concert?->title ?? '-' }}</td>
                            <td class="py-3 px-4 text-cyan-300">{{ $booking->ticketCategory?->name ?? '-' }}</td>
                            <td class="py-3 pl-4 text-white font-semibold">{{ $booking->quantity ?? 1 }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-6 text-center text-slate-400">Belum ada pesanan tiket masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection