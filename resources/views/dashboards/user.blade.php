@extends('layouts.app')

@section('title', 'Dashboard User')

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

    <div class="mb-6">
        <h1 class="text-2xl font-extrabold text-white">Dashboard User</h1>
        <p class="text-xs text-slate-400 mt-0.5">Jelajahi konser dan unduh E-Ticket QR Code untuk penukaran gelang di hari
            H.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-10">
        @forelse ($concerts as $index => $concert)
            @php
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
            <div
                class="rounded-2xl border border-blue-800/60 bg-navy-900/90 overflow-hidden flex flex-col justify-between shadow-lg">
                <div>
                    <div class="relative h-40 w-full overflow-hidden bg-navy-950 border-b border-blue-900/60">
                        <img src="{{ $photoSrc }}" alt="{{ $concert->title }}"
                            onerror="this.onerror=null;this.src='{{ asset($defaultFallback) }}';"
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
@endsection