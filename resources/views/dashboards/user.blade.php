@extends('layouts.app')

@section('title', 'Dashboard User')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-extrabold text-white">Dashboard User</h1>
        <p class="text-xs text-slate-400 mt-0.5">Jelajahi konser dan unduh E-Ticket QR Code untuk penukaran gelang di hari
            H.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-10">
        @forelse ($concerts as $concert)
            <div
                class="rounded-2xl border border-blue-800/60 bg-navy-900/90 overflow-hidden flex flex-col justify-between shadow-lg">
                <div>
                    <div class="relative h-40 w-full overflow-hidden bg-navy-950 border-b border-blue-900/60">
                        <img src="{{ $concert->photoUrl() }}" alt="{{ $concert->title }}"
                            class="w-full h-full object-cover object-top transition duration-300 hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-navy-950/90 via-transparent to-transparent"></div>
                        <span
                            class="absolute bottom-2.5 left-3 rounded-full bg-navy-950/85 border border-blue-700/70 px-2.5 py-0.5 text-[11px] font-medium text-blue-300">
                            {{ $concert->artist }}
                        </span>
                    </div>

                    <div class="p-4">
                        <h3 class="text-base font-bold text-white">{{ $concert->title }}</h3>
                        <p class="text-xs text-slate-400 mt-0.5">{{ $concert->venue }}</p>
                    </div>
                </div>

                <div class="px-4 pb-4">
                    <a href="{{ route('concerts.show', $concert) }}"
                        class="block text-center rounded-xl bg-blue-600 hover:bg-blue-500 py-2 text-xs font-semibold text-white transition">
                        Pesan Tiket
                    </a>
                </div>
            </div>
        @empty
            <div
                class="col-span-full rounded-2xl border border-blue-800/60 bg-navy-900/90 p-6 text-center text-sm text-slate-400">
                Belum ada konser tersedia.
            </div>
        @endforelse
    </div>

    <section class="rounded-2xl border border-blue-800/60 bg-navy-900/90 p-6 shadow-xl">
        <h2 class="text-lg font-bold text-white mb-4">Tiket Saya &amp; E-Ticket QR Code</h2>
        <div class="space-y-3">
            @forelse ($bookings as $booking)
                <div
                    class="rounded-xl border border-blue-900/70 bg-navy-950/80 p-4 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        @if ($booking->concert)
                            <img src="{{ $booking->concert->photoUrl() }}" alt="{{ $booking->concert->title }}"
                                class="w-12 h-12 rounded-lg object-cover object-top border border-blue-800/70 shrink-0">
                        @endif
                        <div>
                            <div class="text-sm font-bold text-white">{{ $booking->concert->title ?? '-' }}</div>
                            <div class="text-xs text-slate-400">
                                Kategori: <span
                                    class="text-blue-300 font-semibold">{{ $booking->ticketCategory->name ?? '-' }}</span>
                                • Jumlah: <span class="text-white font-semibold">{{ $booking->quantity ?? 1 }}</span>
                                • Status: <span
                                    class="uppercase font-semibold text-emerald-300">{{ $booking->status ?? 'pending' }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('bookings.payment', $booking) }}"
                            class="rounded-xl border border-blue-700/80 hover:bg-navy-800 px-3 py-2 text-xs font-semibold text-blue-300 transition">
                            QRIS
                        </a>
                        <a href="{{ route('bookings.download', $booking) }}"
                            class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 px-3.5 py-2 text-xs font-semibold text-white transition">
                            <i class="fa-solid fa-qrcode"></i> Download E-Ticket
                        </a>
                    </div>
                </div>
            @empty
                <div class="text-xs text-slate-400 py-4 text-center">Belum ada pesanan tiket.</div>
            @endforelse
        </div>
    </section>
@endsection