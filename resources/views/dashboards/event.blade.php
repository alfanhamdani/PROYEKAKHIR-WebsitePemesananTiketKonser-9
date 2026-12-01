@extends('layouts.app')

@section('title', 'Dashboard Event (EO)')

@section('content')
    @php
        // Menghitung total keseluruhan pendapatan EO dari seluruh tiket konser yang terjual (status paid)
        $totalEoRevenue = $concerts->flatMap(function ($concert) {
            return $concert->bookings->where('status', 'paid');
        })->sum('total_price');

        $totalTicketsAll = $concerts->flatMap(function ($concert) {
            return $concert->bookings->where('status', 'paid');
        })->sum('quantity');

        $fallbackPhotos = [
            'images/concerts/konser1.jpeg',
            'images/concerts/konser2.jpeg',
            'images/concerts/konser3.jpeg',
            'images/concerts/konser4.jpeg',
            'images/concerts/konser5.jpeg',
            'images/concerts/konser6.jpeg',
        ];
    @endphp
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-white">Dashboard Event (EO)</h1>
            <p class="text-xs text-slate-400 mt-0.5">Kelola konser, pantau hasil penjualan tiket, dan kelola event Anda.</p>
        </div>
        <a href="{{ route('concerts.create') }}"
            class="rounded-xl bg-blue-600 hover:bg-blue-500 px-4 py-2.5 text-xs font-bold text-white shadow-lg shadow-blue-600/25 transition">
            + Tambah Konser
        </a>
    </div>

    {{-- KARTU RINGKASAN PENDAPATAN KESELURUHAN EO --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-8">
        <div class="rounded-2xl border border-blue-800/60 bg-navy-900/90 p-5 shadow-lg">
            <div class="text-xs text-slate-400">Total Seluruh Konser Saya</div>
            <div class="text-2xl font-extrabold text-white mt-1">{{ $concerts->count() }} Event</div>
        </div>
        <div class="rounded-2xl border border-emerald-500/60 bg-navy-900/90 p-5 shadow-lg">
            <div class="text-xs text-emerald-400/90 font-semibold">Total Pendapatan Keseluruhan</div>
            <div class="text-xl font-extrabold text-emerald-300 mt-1">Rp {{ number_format($totalEoRevenue, 0, ',', '.') }}
            </div>
            <div class="text-[10px] text-slate-400 mt-0.5">Akumulasi dari {{ number_format($totalTicketsAll, 0, ',', '.') }}
                tiket terjual</div>
        </div>
    </div>

    <!-- GRID KARTU KONSER -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse ($concerts as $index => $concert)
            @php
                $defaultFallback = $fallbackPhotos[$index % count($fallbackPhotos)];
                $photoSrc = asset($defaultFallback);

                if (method_exists($concert, 'photoUrl')) {
                    $rawPhoto = (string) $concert->photoUrl();
                    $parsedPath = parse_url($rawPhoto, PHP_URL_PATH) ?? '';
                    $relativePublicPath = ltrim($parsedPath, '/');

                    if ($relativePublicPath !== '' && file_exists(public_path($relativePublicPath))) {
                        $photoSrc = $rawPhoto;
                    } elseif (!empty($concert->image)) {
                        $cleanFile = basename((string) $concert->image);
                        $candidate = 'images/concerts/' . $cleanFile;
                        if (file_exists(public_path($candidate))) {
                            $photoSrc = asset($candidate);
                        }
                    }
                }
            @endphp
            <div
                class="rounded-2xl border border-blue-800/60 bg-navy-900/90 overflow-hidden flex flex-col justify-between shadow-xl">
                <div>
                    <!-- Bagian Gambar & Tag Artis -->
                    <div class="relative h-44 w-full overflow-hidden bg-navy-950 border-b border-blue-900/60">
                        <img src="{{ $photoSrc }}" alt="{{ $concert->title }}"
                            onerror="this.onerror=null;this.src='{{ asset($defaultFallback) }}';"
                            class="w-full h-full object-cover object-top transition duration-300 hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-navy-950/90 via-navy-950/20 to-transparent"></div>
                        <span
                            class="absolute bottom-3 left-3 rounded-full bg-navy-950/85 border border-blue-700/70 px-3 py-1 text-[11px] font-semibold text-blue-300 flex items-center gap-1.5 shadow">
                            <i class="fa-solid fa-microphone-lines text-xs"></i> {{ $concert->artist }}
                        </span>
                    </div>

                    <!-- Informasi Judul, Tanggal, & Venue -->
                    <div class="p-5">
                        <h3 class="text-base font-bold text-white tracking-wide">{{ $concert->title }}</h3>

                        <div class="mt-3 space-y-1.5 text-xs text-slate-400">
                            <p class="flex items-center gap-2">
                                <i class="fa-regular fa-calendar text-cyan-400 w-4"></i>
                                {{ $concert->event_date ? \Carbon\Carbon::parse($concert->event_date)->format('d M Y, H:i') . ' WIB' : 'Jadwal segera' }}
                            </p>
                            <p class="flex items-center gap-2">
                                <i class="fa-solid fa-location-dot text-cyan-400 w-4"></i>
                                {{ $concert->venue }}
                            </p>
                        </div>

                        <!-- HASIL PENJUALAN TIKET PER KONSER -->
                        @php
                            $paidBookings = $concert->bookings->where('status', 'paid');
                            $totalTicketsSold = $paidBookings->sum('quantity');
                            $totalRevenue = $paidBookings->sum('total_price');
                        @endphp
                        <div
                            class="mt-4 pt-3 border-t border-blue-900/40 rounded-xl bg-navy-950/50 p-3 border border-blue-900/30">
                            <p class="text-[10px] uppercase tracking-wider text-slate-400 font-semibold mb-1">Hasil Penjualan
                            </p>
                            <div class="flex items-center justify-between">
                                <span
                                    class="text-xs font-bold text-cyan-300">{{ number_format($totalTicketsSold, 0, ',', '.') }}
                                    Tiket Terjual</span>
                                <span class="text-xs font-extrabold text-emerald-400">Rp
                                    {{ number_format($totalRevenue, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TOMBOL AKSI: DETAIL, EDIT, & HAPUS -->
                <div class="px-5 pb-5 pt-2 flex items-center justify-between gap-2 border-t border-blue-900/30">
                    <!-- Tombol Detail (Menuju halaman detail konser) -->
                    <a href="{{ route('concerts.show', $concert) }}"
                        class="flex-1 text-center rounded-xl bg-blue-600 hover:bg-blue-500 py-2.5 px-4 text-xs font-bold text-white transition shadow-md shadow-blue-600/20">
                        Detail Event
                    </a>

                    @auth
                        @if (in_array(strtolower((string) auth()->user()->role), ['admin', 'event'], true))
                            <!-- Tombol Edit -->
                            <a href="{{ route('concerts.edit', $concert) }}" title="Ubah Konser"
                                class="rounded-xl border border-blue-800/70 bg-navy-800/50 hover:bg-navy-800 p-2.5 text-xs text-amber-300 transition flex items-center justify-center">
                                <i class="fa-solid fa-pen"></i>
                            </a>

                            <!-- Tombol Hapus -->
                            <form action="{{ route('concerts.destroy', $concert) }}" method="POST" class="inline"
                                onsubmit="return confirm('Hapus konser ini beserta kategori tiket dan data terkait?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" title="Hapus Konser"
                                    class="rounded-xl border border-rose-900/70 bg-rose-950/30 hover:bg-rose-950/70 p-2.5 text-xs text-rose-400 transition flex items-center justify-center">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        @endif
                    @endauth
                </div>
            </div>
        @empty
            <div
                class="col-span-full rounded-2xl border border-blue-800/60 bg-navy-900/90 p-8 text-center text-sm text-slate-400">
                Belum ada data konser yang dibuat.
            </div>
        @endforelse
    </div>
@endsection