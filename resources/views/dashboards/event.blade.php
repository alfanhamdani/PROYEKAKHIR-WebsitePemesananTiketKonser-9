@extends('layouts.app')

@section('title', 'Dashboard Event (EO)')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-white">Dashboard Event (EO)</h1>
            <p class="text-xs text-slate-400 mt-0.5">Kelola konser dan pantau ketersediaan kategori tiket.</p>
        </div>
        <a href="{{ route('concerts.create') }}"
           class="rounded-xl bg-blue-600 hover:bg-blue-500 px-4 py-2.5 text-xs font-bold text-white shadow-lg shadow-blue-600/25 transition">
            + Tambah Konser
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        @forelse ($concerts as $concert)
            <div class="rounded-2xl border border-blue-800/60 bg-navy-900/90 overflow-hidden flex flex-col justify-between shadow-lg">
                <div>
                    <div class="relative h-40 w-full overflow-hidden bg-navy-950 border-b border-blue-900/60">
                        <img src="{{ $concert->photoUrl() }}"
                             alt="{{ $concert->title }}"
                             class="w-full h-full object-cover object-top transition duration-300 hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-navy-950/90 via-transparent to-transparent"></div>
                        <span class="absolute bottom-2.5 left-3 rounded-full bg-navy-950/85 border border-blue-700/70 px-2.5 py-0.5 text-[11px] font-medium text-blue-300">
                            {{ $concert->artist }}
                        </span>
                    </div>

                    <div class="p-4">
                        <h3 class="text-base font-bold text-white">{{ $concert->title }}</h3>
                        <p class="text-xs text-slate-400 mt-0.5">{{ $concert->venue }}</p>
                    </div>
                </div>

                <div class="px-4 pb-4 flex items-center justify-end gap-2">
                    @auth
                        @if (in_array(strtolower((string) auth()->user()->role), ['admin', 'event'], true))
                            <a href="{{ route('concerts.edit', $concert) }}"
                               title="Ubah"
                               class="rounded-xl border border-blue-800/70 hover:bg-navy-800 px-2.5 py-2 text-xs text-amber-300 transition">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <form action="{{ route('concerts.destroy', $concert) }}"
                                  method="POST"
                                  class="inline"
                                  onsubmit="return confirm('Hapus konser ini beserta kategori tiketnya?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        title="Hapus"
                                        class="rounded-xl border border-rose-900/70 hover:bg-rose-950/70 px-2.5 py-2 text-xs text-rose-400 transition">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        @endif
                    @endauth
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-2xl border border-blue-800/60 bg-navy-900/90 p-6 text-center text-sm text-slate-400">
                Belum ada data konser.
            </div>
        @endforelse
    </div>
@endsection