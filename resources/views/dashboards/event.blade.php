@extends('layouts.app')

@section('title', 'Dashboard Event (EO)')

@section('content')
    @php
        // Hitung pendapatan bersih EO murni dari harga tiket (total_price dikurangi admin_fee)
        $calcTicketRevenue = function ($bookings) {
            return $bookings->where('status', 'paid')->sum(function ($booking) {
                $totalPrice = (float) ($booking->total_price ?? 0);
                $adminFee = (float) ($booking->admin_fee ?? 0);

                if ($totalPrice > 0) {
                    return max(0, $totalPrice - $adminFee);
                }

                $unitPrice = (float) ($booking->ticketCategory->price ?? 0);
                return $unitPrice * (int) ($booking->quantity ?? 0);
            });
        };

        $allBookings = $concerts->flatMap(fn ($concert) => $concert->bookings);
        $totalEoRevenue = $calcTicketRevenue($allBookings);
        $totalTicketsAll = $allBookings->where('status', 'paid')->sum('quantity');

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
            <p class="text-xs text-slate-400 mt-0.5">Kelola konser, pantau hasil penjualan harga tiket, dan lihat daftar pemesan event Anda.</p>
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
            <div class="text-xs text-emerald-400/90 font-semibold">Total Pendapatan Tiket (Tanpa Biaya Admin)</div>
            <div class="text-xl font-extrabold text-emerald-300 mt-1">Rp {{ number_format($totalEoRevenue, 0, ',', '.') }}</div>
            <div class="text-[10px] text-slate-400 mt-0.5">Akumulasi dari {{ number_format($totalTicketsAll, 0, ',', '.') }} tiket terjual</div>
        </div>
    </div>

    <!-- GRID KARTU KONSER -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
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

                $paidBookings = $concert->bookings->where('status', 'paid');
                $totalTicketsSold = $paidBookings->sum('quantity');
                $totalRevenue = $calcTicketRevenue($concert->bookings);
                $concertBookings = $concert->bookings->sortByDesc('created_at');
            @endphp

            <div class="rounded-2xl border border-blue-800/60 bg-navy-900/90 overflow-hidden flex flex-col justify-between shadow-xl">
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

                        <!-- HASIL PENJUALAN HARGA TIKET PER KONSER -->
                        <div class="mt-4 pt-3 rounded-xl bg-navy-950/50 p-3 border border-blue-900/30">
                            <p class="text-[10px] uppercase tracking-wider text-slate-400 font-semibold mb-1">
                                Hasil Penjualan Harga Tiket
                            </p>
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-cyan-300">
                                    {{ number_format($totalTicketsSold, 0, ',', '.') }} Tiket Terjual
                                </span>
                                <span class="text-xs font-extrabold text-emerald-400">
                                    Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <!-- DAFTAR PEMESAN KONSER -->
                        <details class="mt-3 rounded-xl border border-blue-900/40 bg-navy-950/40 group">
                            <summary
                                class="list-none cursor-pointer px-3 py-2.5 flex items-center justify-between text-xs font-semibold text-blue-300 hover:text-white transition">
                                <span class="flex items-center gap-2">
                                    <i class="fa-solid fa-users text-cyan-400"></i>
                                    Daftar Pemesan ({{ $concertBookings->count() }})
                                </span>
                                <i class="fa-solid fa-chevron-down text-[10px] text-slate-400 transition-transform group-open:rotate-180"></i>
                            </summary>

                            <div class="px-3 pb-3 pt-1 border-t border-blue-900/30 max-h-56 overflow-y-auto space-y-2">
                                @forelse ($concertBookings as $booking)
                                    @php
                                        $ticketOnlyPrice = max(0, (float) ($booking->total_price ?? 0) - (float) ($booking->admin_fee ?? 0));
                                        if ($ticketOnlyPrice <= 0) {
                                            $ticketOnlyPrice = (float) ($booking->ticketCategory->price ?? 0) * (int) ($booking->quantity ?? 0);
                                        }

                                        $statusBadge = match ($booking->status) {
                                            'paid' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/40',
                                            'pending' => 'bg-amber-500/15 text-amber-300 border-amber-500/40',
                                            default => 'bg-rose-500/15 text-rose-300 border-rose-500/40',
                                        };
                                    @endphp
                                    <div class="rounded-lg border border-blue-900/40 bg-navy-900/80 p-2.5 text-[11px]">
                                        <div class="flex items-start justify-between gap-2">
                                            <div>
                                                <div class="font-bold text-white">
                                                    {{ $booking->user->name ?? $booking->buyer_name ?? 'Pemesan #' . $booking->id }}
                                                </div>
                                                @if (!empty($booking->user->email))
                                                    <div class="text-[10px] text-slate-400">{{ $booking->user->email }}</div>
                                                @endif
                                            </div>
                                            <span class="px-2 py-0.5 rounded-full border text-[9px] font-bold uppercase {{ $statusBadge }}">
                                                {{ $booking->status }}
                                            </span>
                                        </div>

                                        <div class="mt-1.5 flex items-center justify-between text-[10px] text-slate-300">
                                            <span>
                                                {{ $booking->ticketCategory->name ?? 'Tiket' }} &times; {{ $booking->quantity }}
                                            </span>
                                            <span class="font-bold text-emerald-300">
                                                Rp {{ number_format($ticketOnlyPrice, 0, ',', '.') }}
                                            </span>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-[11px] text-slate-400 text-center py-2">
                                        Belum ada pemesan untuk konser ini.
                                    </p>
                                @endforelse
                            </div>
                        </details>
                    </div>
                </div>

                <!-- TOMBOL AKSI: DETAIL, EDIT, & HAPUS -->
                <div class="px-5 pb-5 pt-2 flex items-center justify-between gap-2 border-t border-blue-900/30">
                    <a href="{{ route('concerts.show', $concert) }}"
                        class="flex-1 text-center rounded-xl bg-blue-600 hover:bg-blue-500 py-2.5 px-4 text-xs font-bold text-white transition shadow-md shadow-blue-600/20">
                        Detail Event
                    </a>

                    @auth
                        @if (in_array(strtolower((string) auth()->user()->role), ['admin', 'event'], true))
                            <a href="{{ route('concerts.edit', $concert) }}" title="Ubah Konser"
                                class="rounded-xl border border-blue-800/70 bg-navy-800/50 hover:bg-navy-800 p-2.5 text-xs text-amber-300 transition flex items-center justify-center">
                                <i class="fa-solid fa-pen"></i>
                            </a>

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