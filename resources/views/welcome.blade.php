<!DOCTYPE html>
<html lang="id" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Concertify — Pemesanan Tiket Konser</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        navy: {
                            800: '#102347',
                            900: '#0b1730',
                            950: '#060d1d',
                        }
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-navy-950 text-slate-100 font-sans antialiased min-h-screen flex flex-col">

    {{-- Navbar --}}
    <nav class="sticky top-0 z-40 border-b border-blue-900/60 bg-navy-950/90 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div
                    class="w-9 h-9 rounded-xl bg-blue-600/20 border border-blue-500/40 flex items-center justify-center text-blue-400">
                    <i class="fa-solid fa-ticket"></i>
                </div>
                <div>
                    <div class="text-sm font-extrabold tracking-wide text-white leading-none">CONCERTIFY</div>
                    <div class="text-[10px] text-slate-400 mt-0.5">Your Ticket, Your Concert</div>
                </div>
            </a>

            <div class="flex items-center gap-2.5">
                @guest
                    <a href="{{ route('register') }}"
                        class="rounded-xl border border-blue-700/80 hover:bg-navy-800 px-3.5 py-2 text-xs font-semibold text-blue-300 transition">
                        Register
                    </a>
                    <a href="{{ route('login') }}"
                        class="rounded-xl bg-blue-600 hover:bg-blue-500 px-4 py-2 text-xs font-semibold text-white shadow-md shadow-blue-600/25 transition">
                        Login
                    </a>
                @else
                    <a href="{{ route(auth()->user()->dashboardRouteName()) }}"
                        class="rounded-xl bg-blue-600/20 border border-blue-500/40 hover:bg-blue-600/30 px-3.5 py-2 text-xs font-semibold text-blue-300 transition">
                        Dashboard {{ ucfirst(auth()->user()->role) }}
                    </a>

                    @if (auth()->user()->role === 'user')
                        <a href="{{ route('concerts.index') }}"
                            class="rounded-xl border border-blue-800/70 hover:bg-navy-800 px-3.5 py-2 text-xs font-medium text-slate-200 transition">
                            Jelajahi Konser
                        </a>
                        <a href="{{ route('bookings.index') }}"
                            class="rounded-xl border border-blue-800/70 hover:bg-navy-800 px-3.5 py-2 text-xs font-medium text-slate-200 transition">
                            Tiket Saya
                        </a>
                    @endif

                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                            class="rounded-xl border border-rose-500/40 bg-rose-500/10 hover:bg-rose-500/20 px-3.5 py-2 text-xs font-semibold text-rose-300 transition">
                            Logout
                        </button>
                    </form>
                @endguest
            </div>
        </div>
    </nav>

    {{-- Konten Utama --}}
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if (session('success'))
            <div class="mb-6 rounded-2xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">
                {{ session('success') }}
            </div>
        @endif

        {{-- Hero Dasar --}}
        <section
            class="rounded-3xl border border-blue-800/60 bg-gradient-to-br from-navy-900 via-blue-950/70 to-navy-950 p-8 sm:p-12 mb-10 shadow-2xl">
            <span
                class="inline-flex items-center gap-2 rounded-full border border-blue-400/30 bg-blue-500/10 px-3.5 py-1 text-xs font-semibold text-blue-300 mb-4">
                Reguler • VIP • VVIP — Tanpa Pilih Kursi
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold text-white tracking-tight max-w-2xl leading-tight">
                Pesan Tiket Konser Favoritmu dengan Cepat &amp; Praktis
            </h1>
            <p class="text-sm sm:text-base text-slate-300 max-w-xl mt-4 leading-relaxed">
                Pilih kategori tiket sesuai kuota yang tersedia, dapatkan E-Ticket digital langsung, dan nikmati konser
                tanpa ribet memilih nomor kursi.
            </p>

            <div class="flex flex-wrap items-center gap-3 mt-7">
                @auth
                    <a href="{{ route(auth()->user()->dashboardRouteName()) }}"
                        class="rounded-xl border border-blue-700/80 bg-navy-900/80 hover:bg-navy-800 px-5 py-3 text-sm font-semibold text-slate-200 transition">
                        Dashboard {{ ucfirst(auth()->user()->role) }}
                    </a>
                @else
                    <a href="{{ route('register') }}"
                        class="rounded-xl bg-blue-600 hover:bg-blue-500 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/30 transition">
                        Register
                    </a>
                    <a href="{{ route('login') }}"
                        class="rounded-xl border border-blue-700/80 bg-navy-900/80 hover:bg-navy-800 px-5 py-3 text-sm font-semibold text-slate-200 transition">
                        Login
                    </a>
                @endguest
            </div>
        </section>

        {{-- Yang Enak Ada Apa Aja --}}
        <section class="mb-12">
            <h2 class="text-xl font-bold text-white mb-1">Yang Enak Ada Apa Aja di Concertify?</h2>
            <p class="text-xs text-slate-400 mb-5">Kemudahan utama yang langsung kamu dapatkan saat pesan tiket konser.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="rounded-2xl border border-blue-800/60 bg-navy-900/80 p-5">
                    <div
                        class="w-10 h-10 rounded-xl bg-blue-500/15 border border-blue-500/30 flex items-center justify-center text-blue-300 mb-3">
                        <i class="fa-solid fa-couch"></i>
                    </div>
                    <h3 class="font-bold text-white text-base mb-1">Tanpa Pilih Nomor Kursi</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">Langsung pilih kategori tiket <strong
                            class="text-slate-200">Reguler</strong>, <strong class="text-slate-200">VIP</strong>, atau
                        <strong class="text-slate-200">VVIP</strong> sesuai kuota tanpa ribet pilih kursi satu per satu.
                    </p>
                </div>

                <div class="rounded-2xl border border-blue-800/60 bg-navy-900/80 p-5">
                    <div
                        class="w-10 h-10 rounded-xl bg-cyan-500/15 border border-cyan-500/30 flex items-center justify-center text-cyan-300 mb-3">
                        <i class="fa-solid fa-ticket-simple"></i>
                    </div>
                    <h3 class="font-bold text-white text-base mb-1">Kuota Jelas &amp; Transparan</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">Sisa kuota tiap kategori tiket tampil jelas di
                        setiap konser sehingga kamu tahu ketersediaan tiket secara langsung.</p>
                </div>

                <div class="rounded-2xl border border-blue-800/60 bg-navy-900/80 p-5">
                    <div
                        class="w-10 h-10 rounded-xl bg-emerald-500/15 border border-emerald-500/30 flex items-center justify-center text-emerald-300 mb-3">
                        <i class="fa-solid fa-mobile-screen-button"></i>
                    </div>
                    <h3 class="font-bold text-white text-base mb-1">E-Ticket Praktis</h3>
                    <p class="text-xs text-slate-400 leading-relaxed">Setelah memesan tiket, E-Ticket tersimpan otomatis
                        dan mudah diakses kapan saja dari akun kamu.</p>
                </div>
            </div>
        </section>

        {{-- Daftar Tiket Konser Tersedia --}}
        <section>
            <div class="mb-5">
                <h2 class="text-xl font-bold text-white">Daftar Tiket Konser Tersedia</h2>
                <p class="text-xs text-slate-400 mt-0.5">Info konser dan sisa kuota kategori Reguler, VIP, serta VVIP.
                </p>
            </div>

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

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @forelse ($concerts as $index => $concert)
                    @php
                        $minPrice = $concert->ticketCategories->min('price');
                        $tiersByName = $concert->ticketCategories->keyBy(fn($item) => strtoupper($item->name));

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
                        class="rounded-2xl border border-blue-800/60 bg-navy-900/90 overflow-hidden flex flex-col justify-between shadow-lg shadow-blue-950/40">
                        <div>
                            <div
                                class="relative h-72 sm:h-80 w-full overflow-hidden bg-navy-950 border-b border-blue-900/60 flex items-center justify-center p-2">
                                <img src="{{ $photoSrc }}"
                                    alt="Foto Konser {{ $concert->title }}"
                                    onerror="this.onerror=null;this.src='{{ asset($defaultFallback) }}';"
                                    class="max-h-full max-w-full w-auto h-auto object-contain rounded-xl transition duration-300 hover:scale-105">
                                <span
                                    class="absolute bottom-3 left-3 inline-flex items-center gap-1.5 rounded-full bg-navy-950/90 border border-blue-700/70 px-3 py-1 text-xs font-medium text-blue-300 backdrop-blur-sm">
                                    <i class="fa-solid fa-microphone text-[10px]"></i> {{ $concert->artist }}
                                </span>
                            </div>

                            <div class="p-6 pb-2">
                                <h3 class="text-xl font-bold text-white mb-4">{{ $concert->title }}</h3>

                                <div class="space-y-2 text-xs text-slate-300 mb-5">
                                    <div class="flex items-center gap-2">
                                        <i class="fa-regular fa-calendar text-blue-400 w-4"></i>
                                        <span>{{ optional($concert->event_date)->format('d M Y, H:i') ?? ($concert->event_date ?? '-') }}</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <i class="fa-solid fa-location-dot text-blue-400 w-4"></i>
                                        <span>{{ $concert->venue }}</span>
                                    </div>
                                </div>

                                <div class="border-t border-blue-900/60 pt-4 mb-5">
                                    <div class="text-[10px] font-semibold tracking-wider uppercase text-slate-400 mb-2.5">
                                        Sisa Kuota per Kategori
                                    </div>
                                    <div class="grid grid-cols-3 gap-2 text-center">
                                        @foreach (['REGULER', 'VIP', 'VVIP'] as $tierCode)
                                            @php $tier = $tiersByName->get($tierCode); @endphp
                                            <div class="rounded-xl border border-blue-900/80 bg-navy-950/80 py-2.5 px-2">
                                                <div class="text-[11px] text-slate-400">{{ ucfirst(strtolower($tierCode)) }}
                                                </div>
                                                <div class="text-sm font-bold text-white mt-0.5">
                                                    {{ $tier ? $tier->available_quota : 0 }}
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="px-6 pb-6 pt-2">
                            <div class="border-t border-blue-900/60 pt-4 flex items-baseline justify-between">
                                <span class="text-xs text-slate-400">Mulai dari</span>
                                <span class="text-base font-extrabold text-blue-300">
                                    Rp {{ number_format($minPrice ?? 0, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div
                        class="col-span-full rounded-2xl border border-blue-800/60 bg-navy-900/90 p-8 text-center text-sm text-slate-400">
                        Belum ada konser yang dipublikasikan saat ini.
                    </div>
                @endforelse
            </div>
        </section>
    </main>

    {{-- Footer --}}
    <footer class="border-t border-blue-900/50 py-6 text-center text-xs text-slate-500">
        &copy; {{ date('Y') }} Concertify. Semua hak cipta dilindungi.
    </footer>

</body>

</html>