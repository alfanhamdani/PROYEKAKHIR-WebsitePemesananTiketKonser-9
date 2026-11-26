@extends('layouts.app')

@section('title', 'Detail Pesanan & E-Ticket — ' . $booking->booking_code)

@section('content')
    @php
        $methodLabels = [
            'QRIS' => 'QRIS (Semua E-Wallet & M-Banking)',
            'VA_BCA' => 'Virtual Account BCA',
            'VA_MANDIRI' => 'Virtual Account Mandiri',
            'VA_BRI' => 'Virtual Account BRI',
            'EWALLET_GOPAY' => 'E-Wallet GoPay',
            'EWALLET_DANA' => 'E-Wallet DANA',
            'EWALLET_OVO' => 'E-Wallet OVO',
        ];
        $methodName = $methodLabels[$booking->payment_method] ?? ($booking->payment_method ?? 'QRIS');
    @endphp

    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('bookings.index') }}" class="text-sm text-blue-300 hover:text-blue-200 transition">
            &larr; Kembali ke Daftar Pemesanan
        </a>
        <span class="font-mono text-xs text-blue-300 bg-navy-900 border border-blue-800/60 px-3 py-1.5 rounded-xl">
            {{ $booking->booking_code }}
        </span>
    </div>

    @if (session('success'))
        <div class="mb-5 rounded-xl border border-emerald-500/40 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-5 rounded-xl border border-rose-500/40 bg-rose-500/10 px-4 py-3 text-sm text-rose-300">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Panel Status & Metode Pembayaran --}}
    <div class="mb-6 rounded-2xl border border-blue-800/60 bg-navy-900/90 p-5 shadow-xl">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-blue-900/60 pb-4 mb-4">
            <div>
                <p class="text-xs text-slate-400">Metode Pembayaran</p>
                <p class="text-sm font-bold text-white">{{ $methodName }}</p>
            </div>

            <div>
                @if ($booking->status === 'paid')
                    <span class="rounded-full bg-emerald-500/15 border border-emerald-400/40 px-3 py-1 text-xs font-semibold text-emerald-300">
                        LUNAS @if($booking->paid_at) &bull; {{ $booking->paid_at->format('d M Y, H:i') }} WIB @endif
                    </span>
                @elseif ($booking->status === 'expired')
                    <span class="rounded-full bg-rose-500/15 border border-rose-400/40 px-3 py-1 text-xs font-semibold text-rose-300">
                        KEDALUWARSA
                    </span>
                @else
                    <span class="rounded-full bg-amber-500/15 border border-amber-400/40 px-3 py-1 text-xs font-semibold text-amber-300">
                        MENUNGGU PEMBAYARAN
                    </span>
                @endif
            </div>
        </div>

        @if ($booking->status === 'pending')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-center">
                <div class="rounded-xl border border-blue-800/60 bg-navy-950 p-4">
                    <p class="text-xs text-slate-400 mb-1">
                        {{ $booking->payment_method === 'QRIS' ? 'Kode Referensi QRIS' : 'Nomor Virtual Account / Tujuan Bayar' }}
                    </p>
                    <p class="font-mono text-lg font-bold tracking-wider text-blue-300 select-all">
                        {{ $booking->payment_code ?? $booking->booking_code }}
                    </p>
                    <p class="mt-2 text-xs text-slate-400">
                        Total Tagihan: <strong class="text-emerald-400">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong>
                    </p>
                    @if ($booking->expires_at)
                        <p class="mt-1 text-xs text-amber-300">
                            Batas bayar: {{ $booking->expires_at->format('d M Y, H:i') }} WIB
                        </p>
                    @endif
                </div>

                <div class="flex flex-col justify-between gap-3">
                    <p class="text-xs text-slate-300 leading-relaxed">
                        Setelah menyelesaikan pembayaran sesuai metode dan nominal yang tertera, tekan tombol di bawah untuk mengonfirmasi pembayaran dan mengaktifkan E-Ticket.
                    </p>
                    <form action="{{ route('bookings.pay', $booking) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full rounded-xl bg-emerald-600 hover:bg-emerald-500 px-4 py-2.5 text-sm font-semibold text-white transition">
                            Konfirmasi Pembayaran Sekarang
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>

    {{-- Kartu E-Ticket --}}
    <div class="rounded-2xl border border-blue-800/50 bg-navy-900/90 p-6 shadow-xl">
        <div class="flex flex-wrap items-start justify-between gap-4 border-b border-dashed border-blue-800/70 pb-5 mb-5">
            <div>
                <p class="text-xs uppercase tracking-wider text-blue-300 font-semibold mb-1">E-Ticket Konser (Tanpa Nomor Kursi)</p>
                <h1 class="text-2xl font-bold text-white">{{ $booking->concert?->title ?? '-' }}</h1>
                <p class="text-sm text-slate-300 mt-1">{{ $booking->concert?->artist ?? '-' }} &bull; {{ $booking->concert?->venue ?? '-' }}</p>
            </div>

            <div class="text-right">
                <span class="inline-block rounded-xl bg-blue-500/15 border border-blue-400/30 px-3.5 py-1.5 text-xs font-bold text-blue-200">
                    ZONA: {{ strtoupper($booking->ticketCategory?->name ?? '-') }}
                </span>
                <p class="text-xs text-slate-400 mt-2">
                    Jadwal: {{ optional($booking->concert?->event_date)->format('d M Y, H:i') }} WIB
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-sm">
            <div class="rounded-xl border border-blue-900/60 bg-navy-950/80 p-3.5">
                <div class="text-xs text-slate-400">Pemesan</div>
                <div class="font-semibold text-white mt-0.5">{{ $booking->user?->name ?? '-' }}</div>
                <div class="text-xs text-slate-400">{{ $booking->user?->email ?? '' }}</div>
            </div>

            <div class="rounded-xl border border-blue-900/60 bg-navy-950/80 p-3.5">
                <div class="text-xs text-slate-400">Jumlah Tiket</div>
                <div class="font-semibold text-white mt-0.5">{{ $booking->quantity }} Tiket</div>
                <div class="text-xs text-slate-400">Akses area zona {{ $booking->ticketCategory?->name ?? '-' }}</div>
            </div>

            <div class="rounded-xl border border-blue-900/60 bg-navy-950/80 p-3.5">
                <div class="text-xs text-slate-400">Total Pembayaran</div>
                <div class="font-bold text-emerald-400 mt-0.5">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</div>
                <div class="text-xs text-slate-400">{{ $methodName }}</div>
            </div>

            <div class="rounded-xl border border-blue-900/60 bg-navy-950/80 p-3.5">
                <div class="text-xs text-slate-400">Status E-Ticket</div>
                @if ($booking->status === 'paid')
                    <div class="font-bold text-emerald-400 mt-0.5">AKTIF / VALID</div>
                    <div class="text-xs text-slate-400">Siap ditunjukkan saat masuk</div>
                @elseif ($booking->status === 'expired')
                    <div class="font-bold text-rose-400 mt-0.5">KEDALUWARSA</div>
                    <div class="text-xs text-slate-400">Melewati batas pembayaran</div>
                @else
                    <div class="font-bold text-amber-300 mt-0.5">MENUNGGU BAYAR</div>
                    <div class="text-xs text-slate-400">Aktif setelah lunas</div>
                @endif
            </div>
        </div>
    </div>
@endsection