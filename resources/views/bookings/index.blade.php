@extends('layouts.app')

@section('title', in_array(auth()->user()?->role, ['admin', 'petugas']) ? 'Semua Pemesanan Tiket' : 'Tiket Saya')

@section('content')
    @php
        $isStaff = in_array(auth()->user()?->role, ['admin', 'petugas']);
    @endphp

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-white">
                {{ $isStaff ? 'Rekap Pemesanan Tiket' : 'Riwayat Pemesanan Tiket' }}
            </h1>
            <p class="text-xs sm:text-sm text-slate-400">
                {{ $isStaff
        ? 'Seluruh transaksi pembelian tiket konser dari pengguna berdasarkan kategori Reguler, VIP, dan VVIP.'
        : 'Daftar pesanan tiket konser berdasarkan kategori Reguler, VIP, dan VVIP.' }}
            </p>
        </div>
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('concerts.index') }}" class="text-sm text-blue-300 hover:text-blue-200 transition">
                &larr; Kembali
            </a>

            <a href="{{ route('concerts.index') }}"
            class="rounded-xl bg-blue-600 hover:bg-blue-500 px-4 py-2 text-xs sm:text-sm font-semibold text-white transition">
            + Pesan Tiket Lagi
        </a>
        </div>
    </div>

    <div class="overflow-x-auto rounded-2xl border border-blue-800/50 bg-navy-900/90">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-blue-800/60 bg-navy-950/70 text-xs uppercase text-slate-400">
                <tr>
                    <th class="px-4 py-3.5">Kode</th>
                    @if ($isStaff)
                        <th class="px-4 py-3.5">Pembeli</th>
                    @endif
                    <th class="px-4 py-3.5">Konser</th>
                    <th class="px-4 py-3.5">Kategori</th>
                    <th class="px-4 py-3.5">Jumlah</th>
                    <th class="px-4 py-3.5">Total</th>
                    <th class="px-4 py-3.5">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-blue-900/50">
                @forelse ($bookings as $booking)
                    <tr class="hover:bg-navy-800/40">
                        <td class="px-4 py-3.5 font-mono text-xs text-blue-300">{{ $booking->booking_code }}</td>
                        @if ($isStaff)
                            <td class="px-4 py-3.5">
                                <div class="font-medium text-white">{{ $booking->user?->name ?? '-' }}</div>
                                <div class="text-xs text-slate-400">{{ $booking->user?->email ?? '' }}</div>
                            </td>
                        @endif
                        <td class="px-4 py-3.5 font-semibold text-white">{{ $booking->concert?->title ?? '-' }}</td>
                        <td class="px-4 py-3.5">
                            <span
                                class="rounded-lg bg-blue-500/15 border border-blue-400/30 px-2.5 py-1 text-xs font-semibold text-blue-200">
                                {{ $booking->ticketCategory?->name ?? '-' }}
                            </span>
                        </td>
                        <td class="px-4 py-3.5 text-slate-200">{{ $booking->quantity }} tiket</td>
                        <td class="px-4 py-3.5 font-semibold text-emerald-400">Rp
                            {{ number_format($booking->total_price, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3.5 flex items-center gap-2">
                            <a href="{{ route('bookings.payment', $booking) }}"
                                class="rounded-xl border border-blue-700/80 hover:bg-navy-800 px-3 py-2 text-xs font-semibold text-blue-300 transition">
                                QRIS
                            </a>
                            <a href="{{ route('bookings.download', $booking) }}"
                                class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 px-3.5 py-2 text-xs font-semibold text-white transition">
                                <i class="fa-solid fa-qrcode"></i> Download E-Ticket
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $isStaff ? 7 : 6 }}" class="px-4 py-8 text-center text-slate-400">Belum ada pemesanan
                            tiket.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $bookings->links() }}
    </div>
@endsection