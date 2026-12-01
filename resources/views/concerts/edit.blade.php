@extends('layouts.app')

@section('title', 'Ubah Konser')

@section('content')
    @php
        $userRole = strtolower((string) auth()->user()?->role);
        $isAdmin = $userRole === 'admin';
        $cancelUrl = $isAdmin ? url('/admin/dashboard') : url('/event/dashboard');
    @endphp

    <div class="max-w-4xl mx-auto rounded-2xl border border-blue-800/50 bg-navy-900/90 p-6 sm:p-8 shadow-xl">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-6">
            <h1 class="text-2xl font-bold text-white">
                {{ $isAdmin ? 'Moderasi Konser: ' : 'Ubah Konser: ' }}{{ $concert->title }}
            </h1>
            @if ($isAdmin)
                <span
                    class="rounded-full border border-amber-500/40 bg-amber-500/10 px-3 py-1 text-xs font-semibold text-amber-300">
                    Mode Moderator Admin (Hanya Ubah Status Publish)
                </span>
            @endif
        </div>

        {{-- Pastikan enctype="multipart/form-data" ada agar file foto dapat terkirim --}}
        <form action="{{ route('concerts.update', $concert) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
                {{-- KONTROL UBAH FOTO / POSTER KONSER --}}
                <div class="md:col-span-2 rounded-2xl border border-blue-800/60 bg-navy-950/80 p-5">
                    <label class="block text-sm font-bold text-white mb-2">Poster / Foto Konser</label>
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                        @if ($concert->image)
                            <div class="shrink-0">
                                <img src="{{ $concert->photoUrl() }}" alt="{{ $concert->title }}"
                                    class="w-20 h-20 rounded-xl object-cover object-top border border-blue-800/70">
                                <span class="block text-[10px] text-slate-400 mt-1 text-center">Foto Saat Ini</span>
                            </div>
                        @endif
                        <div class="flex-1 w-full">
                            <p class="text-xs text-slate-400 mb-2">
                                {{ $isAdmin ? 'Foto konser dikelola oleh EO.' : 'Unggah foto baru jika ingin mengganti poster konser (Format: JPG, JPEG, PNG).' }}
                            </p>
                            <input type="file" name="photo" accept="image/*" @disabled($isAdmin)
                                class="w-full text-xs text-slate-300 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-500 file:cursor-pointer cursor-pointer rounded-xl border border-blue-900/80 bg-navy-950 p-2 focus:outline-none disabled:opacity-60 disabled:cursor-not-allowed">
                            @error('photo')
                                <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-200 mb-1.5">Judul Konser</label>
                    <input type="text" name="title" value="{{ old('title', $concert->title) }}" @disabled($isAdmin)
                        class="w-full rounded-xl border bg-navy-950 px-3.5 py-2.5 text-sm text-white focus:outline-none disabled:opacity-60 disabled:cursor-not-allowed {{ $errors->has('title') ? 'border-rose-500' : 'border-blue-800/70 focus:border-blue-500' }}">
                    @error('title')
                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-200 mb-1.5">Artis / Penampil</label>
                    <input type="text" name="artist" value="{{ old('artist', $concert->artist) }}" @disabled($isAdmin)
                        class="w-full rounded-xl border bg-navy-950 px-3.5 py-2.5 text-sm text-white focus:outline-none disabled:opacity-60 disabled:cursor-not-allowed {{ $errors->has('artist') ? 'border-rose-500' : 'border-blue-800/70 focus:border-blue-500' }}">
                    @error('artist')
                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-200 mb-1.5">Lokasi / Venue</label>
                    <input type="text" name="venue" value="{{ old('venue', $concert->venue) }}" @disabled($isAdmin)
                        class="w-full rounded-xl border bg-navy-950 px-3.5 py-2.5 text-sm text-white focus:outline-none disabled:opacity-60 disabled:cursor-not-allowed {{ $errors->has('venue') ? 'border-rose-500' : 'border-blue-800/70 focus:border-blue-500' }}">
                    @error('venue')
                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-200 mb-1.5">Tanggal & Waktu Konser</label>
                    <input type="datetime-local" name="event_date" @disabled($isAdmin)
                        value="{{ old('event_date', optional($concert->event_date)->format('Y-m-d\TH:i')) }}"
                        class="w-full rounded-xl border bg-navy-950 px-3.5 py-2.5 text-sm text-white focus:outline-none disabled:opacity-60 disabled:cursor-not-allowed {{ $errors->has('event_date') ? 'border-rose-500' : 'border-blue-800/70 focus:border-blue-500' }}">
                    @error('event_date')
                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-200 mb-1.5">Deskripsi</label>
                    <textarea name="description" rows="3" @disabled($isAdmin)
                        class="w-full rounded-xl border bg-navy-950 px-3.5 py-2.5 text-sm text-white focus:outline-none disabled:opacity-60 disabled:cursor-not-allowed {{ $errors->has('description') ? 'border-rose-500' : 'border-blue-800/70 focus:border-blue-500' }}">{{ old('description', $concert->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- KOTAK STATUS PUBLISH (DAPAT DIUBAH ADMIN & EO) -->
                <div
                    class="md:col-span-2 rounded-xl border {{ $isAdmin ? 'border-amber-500/50 bg-amber-950/20 p-4' : 'border-transparent' }}">
                    <label class="inline-flex items-center gap-2.5 text-sm text-slate-200 cursor-pointer">
                        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $concert->is_published))
                            class="rounded border-blue-700 bg-navy-950 text-blue-600 focus:ring-blue-500">
                        <span class="font-semibold">Publikasikan konser</span>
                    </label>
                    @if ($isAdmin)
                        <p class="text-xs text-slate-400 mt-1 ml-6">Centang untuk menampilkan konser ke publik, atau hilangkan
                            centang untuk menyembunyikannya.</p>
                    @endif
                </div>
            </div>

            <!-- PENGATURAN TIKET (DIKUNCI JIKA ADMIN) -->
            <div class="border-t border-blue-900/60 pt-6 mb-6 {{ $isAdmin ? 'opacity-70' : '' }}">
                <h3 class="text-base font-bold text-white mb-1">Pengaturan Kategori & Kuota Tiket (Tanpa Pilih Kursi)</h3>
                <p class="text-xs text-slate-400 mb-4">
                    {{ $isAdmin ? 'Rincian harga dan kuota tiket dikelola sepenuhnya oleh Event Organizer (EO).' : 'Atur harga dan total kuota untuk tier Reguler, VIP, dan VVIP.' }}
                </p>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach (['Reguler', 'VIP', 'VVIP'] as $tierName)
                        @php $existing = $concert->ticketCategories->firstWhere('name', $tierName); @endphp
                        <div class="rounded-2xl border border-blue-800/60 bg-navy-950/80 p-4 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-blue-300 text-sm">{{ $tierName }}</span>
                                @if ($existing)
                                    <span class="text-[11px] text-slate-400">Sisa: {{ $existing->available_quota }}</span>
                                @endif
                            </div>

                            <div>
                                <label class="block text-xs text-slate-300 mb-1">Harga (Rp)</label>
                                <input type="number" name="tiers[{{ $tierName }}][price]" min="1000" step="1000"
                                    @disabled($isAdmin)
                                    value="{{ old('tiers.' . $tierName . '.price', optional($existing)->price) }}"
                                    class="w-full rounded-xl border border-blue-800/70 bg-navy-900 px-3 py-2 text-sm text-white focus:border-blue-500 focus:outline-none disabled:cursor-not-allowed">
                                @error('tiers.' . $tierName . '.price')
                                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-xs text-slate-300 mb-1">Total Kuota Tiket</label>
                                <input type="number" name="tiers[{{ $tierName }}][total_quota]" min="1" @disabled($isAdmin)
                                    value="{{ old('tiers.' . $tierName . '.total_quota', optional($existing)->total_quota) }}"
                                    class="w-full rounded-xl border border-blue-800/70 bg-navy-900 px-3 py-2 text-sm text-white focus:border-blue-500 focus:outline-none disabled:cursor-not-allowed">
                                @error('tiers.' . $tierName . '.total_quota')
                                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- BAGIAN PETUGAS LAPANGAN -->
            <div class="border-t border-blue-900/60 pt-6 mb-6">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-base font-bold text-white mb-1">Petugas Lapangan Terkait</h3>
                        <p class="text-xs text-slate-400">Daftar petugas yang memantau konser ini.</p>
                    </div>
                </div>

                <div class="space-y-3 mb-4">
                    @forelse ($concert->petugas as $p)
                        <div class="flex items-center justify-between rounded-xl border border-blue-900/50 bg-navy-950/60 p-3">
                            <div>
                                <p class="text-xs font-bold text-white">{{ $p->name }}</p>
                                <p class="text-[11px] text-slate-400">{{ $p->email }}</p>
                            </div>
                            @unless ($isAdmin)
                                <button type="submit" form="remove-petugas-{{ $p->id }}"
                                    class="rounded-lg bg-rose-500/10 hover:bg-rose-500/20 border border-rose-500/30 px-2.5 py-1 text-[11px] font-semibold text-rose-300 transition">
                                    Hapus Penugasan
                                </button>
                            @endunless
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 italic">Belum ada petugas lapangan yang ditugaskan ke konser ini.</p>
                    @endforelse
                </div>

                <!-- Form Tambah Petugas Hanya Muncul untuk EO -->
                @unless ($isAdmin)
                    <div class="rounded-2xl border border-blue-800/60 bg-navy-950/80 p-4 space-y-3">
                        <h4 class="text-xs font-bold text-blue-300 uppercase tracking-wider">Tambah Petugas Baru untuk Konser
                            Ini</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-[11px] text-slate-300 mb-1">Nama Petugas</label>
                                <input type="text" name="new_petugas[name]" value="{{ old('new_petugas.name') }}"
                                    class="w-full rounded-xl border border-blue-800/70 bg-navy-900 px-3 py-2 text-xs text-white focus:border-blue-500 focus:outline-none"
                                    placeholder="Nama Petugas">
                            </div>
                            <div>
                                <label class="block text-[11px] text-slate-300 mb-1">Email Petugas</label>
                                <input type="email" name="new_petugas[email]" value="{{ old('new_petugas.email') }}"
                                    class="w-full rounded-xl border border-blue-800/70 bg-navy-900 px-3 py-2 text-xs text-white focus:border-blue-500 focus:outline-none"
                                    placeholder="email@petugas.com">
                                @error('new_petugas.email')
                                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-[11px] text-slate-300 mb-1">Password</label>
                                <input type="password" name="new_petugas[password]"
                                    class="w-full rounded-xl border border-blue-800/70 bg-navy-900 px-3 py-2 text-xs text-white focus:border-blue-500 focus:outline-none"
                                    placeholder="Min. 8 karakter">
                            </div>
                        </div>
                    </div>
                @endunless
            </div>

            <div class="flex items-center gap-3">
                <button type="submit"
                    class="rounded-xl bg-blue-600 hover:bg-blue-500 px-5 py-2.5 text-sm font-semibold text-white transition">
                    {{ $isAdmin ? 'Simpan Status Publikasi' : 'Perbarui Konser' }}
                </button>
                <a href="{{ $cancelUrl }}"
                    class="rounded-xl border border-slate-700 hover:bg-navy-800 px-4 py-2.5 text-sm font-medium text-slate-300 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection