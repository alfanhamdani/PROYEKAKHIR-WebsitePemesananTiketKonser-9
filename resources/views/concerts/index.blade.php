@extends('layouts.app')

@section('title', 'Daftar Konser')

@section('content')
    @php
        $fallbackPhotos = [
            'images/concerts/konser1.jpeg',
            'images/concerts/konser2.jpeg',
            'images/concerts/konser3.jpeg',
            'images/concerts/konser4.jpeg',
            'images/concerts/konser5.jpeg',
            'images/concerts/konser6.jpeg',
        ];
    @endphp

    <section
        class="relative overflow-hidden rounded-3xl border border-blue-700/40 bg-gradient-to-r from-navy-900 via-navy-800 to-blue-950 p-6 sm:p-10 mb-8 shadow-2xl shadow-blue-950/60">
        <div class="max-w-2xl relative z-10">
            <span
                class="inline-flex items-center gap-2 rounded-full border border-blue-400/30 bg-blue-500/10 px-3 py-1 text-xs font-semibold text-blue-300 mb-4">
                <i class="fa-solid fa-sparkles"></i> Reguler • VIP • VVIP — Tanpa Pilih Kursi
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-white leading-tight mb-3">
                Find Your <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-300">Next
                    Concert</span>
            </h1>
            <p class="text-sm sm:text-base text-slate-300 mb-6">
                Pesan tiket konser favoritmu langsung berdasarkan kategori <strong class="text-white">Reguler</strong>,
                <strong class="text-white">VIP</strong>, atau <strong class="text-white">VVIP</strong> sesuai kuota yang
                tersedia.
            </p>
            <div class="flex flex-wrap items-center gap-3">
                <a href="#daftar-konser"
                    class="inline-flex items-center gap-2 rounded-xl bg-blue-600 hover:bg-blue-500 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/30 transition">
                    <span>Jelajahi Konser</span>
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>
                <a href="{{ route('bookings.index') }}"
                    class="inline-flex items-center gap-2 rounded-xl border border-blue-500/40 bg-navy-950/60 hover:bg-navy-900 px-4 py-2.5 text-sm font-semibold text-blue-200 transition">
                    <i class="fa-solid fa-ticket text-xs"></i>
                    <span>Lihat E-Ticket Saya</span>
                </a>
            </div>
        </div>
    </section>

    <div id="daftar-konser" class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold text-white">Konser Tersedia</h2>
            <p class="text-xs sm:text-sm text-slate-400">Pilih konser lalu tentukan kategori tiket dan jumlah tiket yang
                diinginkan.</p>
        </div>

        <form method="GET" action="{{ route('concerts.index') }}" class="flex flex-wrap items-center gap-2.5">
            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari judul, artis, atau venue..."
                class="w-full sm:w-64 rounded-xl border border-blue-800/70 bg-navy-900 px-3.5 py-2 text-sm text-white placeholder-slate-400 focus:border-blue-500 focus:outline-none">
            <label
                class="inline-flex items-center gap-2 rounded-xl border border-blue-800/70 bg-navy-900 px-3 py-2 text-xs text-slate-300 cursor-pointer">
                <input type="checkbox" name="hanya_published" value="1" @checked(request()->boolean('hanya_published'))
                    class="rounded border-blue-700 bg-navy-950 text-blue-600 focus:ring-blue-500">
                <span>Published saja</span>
            </label>
            <button type="submit"
                class="rounded-xl bg-blue-600 hover:bg-blue-500 px-4 py-2 text-sm font-semibold text-white transition">
                Cari
            </button>
            @if (request()->hasAny(['cari', 'hanya_published']))
                <a href="{{ route('concerts.index') }}"
                    class="rounded-xl border border-slate-700 px-3 py-2 text-xs text-slate-300 hover:bg-navy-800 transition">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($concerts as $index => $concert)
            @php
                $eventDate = $concert->event_date ? \Carbon\Carbon::parse($concert->event_date) : null;
                $isExpired = $eventDate ? $eventDate->isPast() : false;

                $minPrice = $concert->ticketCategories->min('price');
                $defaultFallback = $fallbackPhotos[$index % count($fallbackPhotos)];
                $photoSrc = asset($defaultFallback);

                $rawImage = trim((string) ($concert->image ?? ''));
                if ($rawImage !== '') {
                    $cleanFile = basename($rawImage);
                    if (file_exists(public_path('images/concerts/' . $cleanFile))) {
                        $photoSrc = asset('images/concerts/' . $cleanFile);
                    } elseif (file_exists(public_path(ltrim($rawImage, '/')))) {
                        $photoSrc = asset(ltrim($rawImage, '/'));
                    } elseif (file_exists(public_path('storage/' . ltrim($rawImage, '/')))) {
                        $photoSrc = asset('storage/' . ltrim($rawImage, '/'));
                    }
                } elseif (method_exists($concert, 'photoUrl')) {
                    $rawPhoto = (string) $concert->photoUrl();
                    $parsedPath = parse_url($rawPhoto, PHP_URL_PATH) ?? '';
                    $relativePublicPath = ltrim($parsedPath, '/');
                    if ($relativePublicPath !== '' && file_exists(public_path($relativePublicPath))) {
                        $photoSrc = $rawPhoto;
                    }
                }
            @endphp
            <article
                class="group rounded-2xl border {{ $isExpired ? 'border-slate-700/70 opacity-85' : 'border-blue-800/50 hover:border-blue-500/70' }} bg-navy-900/90 transition overflow-hidden flex flex-col justify-between shadow-lg shadow-black/25">
                <div>
                    <!-- Bagian Header & Gambar Konser -->
                    <div class="relative h-48 w-full overflow-hidden bg-navy-950 border-b border-blue-900/60">
                        <img src="{{ $photoSrc }}" alt="{{ $concert->title }}"
                            onerror="this.onerror=null;this.src='{{ asset($defaultFallback) }}';"
                            class="w-full h-full object-cover object-top transition duration-300 {{ $isExpired ? 'grayscale-[40%]' : 'group-hover:scale-105' }}">

                        <!-- Gradient Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-navy-950 via-navy-950/40 to-transparent"></div>

                        <!-- Badge Artis, Status Waktu & Draft -->
                        <div class="absolute top-3 left-3 right-3 flex items-center justify-between gap-2 z-10">
                            <span
                                class="inline-flex items-center gap-1.5 rounded-full bg-navy-950/85 border border-blue-700/70 px-3 py-1 text-[11px] font-semibold text-blue-300 backdrop-blur-sm">
                                <i class="fa-solid fa-microphone-lines text-[10px]"></i> {{ $concert->artist }}
                            </span>

                            <div class="flex items-center gap-1.5">
                                @if ($isExpired)
                                    <span
                                        class="rounded-full bg-rose-500/20 border border-rose-400/50 px-2.5 py-0.5 text-[11px] font-semibold text-rose-300 backdrop-blur-sm">
                                        Pemesanan Ditutup
                                    </span>
                                @endif
                                @if (!$concert->is_published)
                                    <span
                                        class="rounded-full bg-amber-500/20 border border-amber-400/40 px-2.5 py-0.5 text-[11px] font-medium text-amber-300 backdrop-blur-sm">
                                        Draft
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Judul Konser di atas Gambar -->
                        <div class="absolute bottom-3 left-3 right-3 z-10">
                            <h3
                                class="text-base font-bold text-white group-hover:text-blue-300 transition line-clamp-2 drop-shadow-md">
                                {{ $concert->title }}
                            </h3>
                        </div>
                    </div>

                    <!-- Bagian Detail Info -->
                    <div class="p-5 space-y-4">
                        <div class="text-xs text-slate-300 space-y-2">
                            <div class="flex items-center gap-2.5">
                                <i class="fa-regular fa-calendar {{ $isExpired ? 'text-rose-400' : 'text-blue-400' }} w-4 text-center"></i>
                                <span class="{{ $isExpired ? 'text-rose-300' : '' }}">
                                    {{ $eventDate ? $eventDate->format('d M Y, H:i') . ' WIB' : '-' }}
                                </span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <i class="fa-solid fa-location-dot text-blue-400 w-4 text-center"></i>
                                <span class="line-clamp-1">{{ $concert->venue }}</span>
                            </div>
                        </div>

                        <!-- Kategori & Sisa Kuota -->
                        <div class="pt-3 border-t border-blue-900/50">
                            <div class="text-[11px] uppercase tracking-wider text-slate-400 mb-2 font-medium">Sisa Kuota per
                                Kategori</div>
                            <div class="grid grid-cols-3 gap-1.5 text-center">
                                @foreach ($concert->ticketCategories as $tier)
                                    <div class="rounded-xl border border-blue-800/50 bg-navy-950/80 px-2 py-1.5">
                                        <div class="text-[10px] font-bold text-blue-300 truncate">{{ $tier->name }}</div>
                                        <div class="text-xs font-semibold text-white mt-0.5">
                                            {{ $isExpired ? 0 : $tier->available_quota }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bagian Footer: Harga & Aksi Tombol -->
                <div class="px-5 py-4 bg-navy-950/60 border-t border-blue-900/50 flex items-center justify-between gap-2">
                    <div>
                        <div class="text-[11px] text-slate-400">Mulai dari</div>
                        <div class="text-sm font-bold text-blue-300">
                            {{ $minPrice ? 'Rp ' . number_format($minPrice, 0, ',', '.') : '-' }}
                        </div>
                    </div>

                    <div class="flex items-center gap-1.5">
                        @if ($isExpired)
                            <span
                                class="inline-flex items-center gap-1.5 rounded-xl border border-slate-700 bg-slate-800/80 px-3.5 py-2 text-xs font-semibold text-slate-400 cursor-not-allowed">
                                <i class="fa-solid fa-ban text-[11px]"></i>
                                <span>Konser Berakhir</span>
                            </span>
                        @else
                            <a href="{{ route('concerts.show', $concert) }}"
                                class="rounded-xl bg-blue-600 hover:bg-blue-500 px-3.5 py-2 text-xs font-semibold text-white transition shadow-sm">
                                Detail & Pesan
                            </a>
                        @endif

                        @auth
                            @if (in_array(strtolower((string) auth()->user()->role), ['admin'], true))
                                <a href="{{ route('concerts.edit', $concert) }}" title="Ubah"
                                    class="rounded-xl border border-blue-800/70 hover:bg-navy-800 px-2.5 py-2 text-xs text-amber-300 transition">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <form action="{{ route('concerts.destroy', $concert) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Hapus konser ini beserta kategori tiketnya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Hapus"
                                        class="rounded-xl border border-rose-900/70 hover:bg-rose-950/70 px-2.5 py-2 text-xs text-rose-400 transition">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            @endif
                        @endauth
                    </div>
                </div>
            </article>
        @empty
            <div class="col-span-full rounded-2xl border border-blue-800/50 bg-navy-900/70 p-10 text-center text-slate-400">
                Belum ada data konser yang sesuai.
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $concerts->links() }}
    </div>
@endsection