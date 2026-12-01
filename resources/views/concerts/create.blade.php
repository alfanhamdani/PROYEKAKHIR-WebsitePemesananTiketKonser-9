@extends('layouts.app')

@section('title', 'Tambah Konser')

@section('content')
    <div class="max-w-4xl mx-auto rounded-2xl border border-blue-800/50 bg-navy-900/90 p-6 sm:p-8 shadow-xl">
        <h1 class="text-2xl font-bold text-white mb-6">Tambah Konser Baru & Petugas Lapangan</h1>

        <form action="{{ route('concerts.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            {{-- Input Foto / Poster Konser --}}
            <div class="rounded-xl border border-blue-800/60 bg-navy-950/70 p-5 space-y-2">
                <label class="block text-sm font-bold text-white mb-1">Poster / Foto Konser</label>
                <p class="text-xs text-slate-400 mb-2">Format yang didukung: JPG, JPEG, PNG (Maks. 2MB).</p>
                <input type="file" name="photo" accept="image/*"
                    class="w-full text-xs text-slate-300 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-500 file:cursor-pointer cursor-pointer rounded-xl border border-blue-900/80 bg-navy-950 p-2 focus:outline-none">
                @error('photo')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Form Konser yang sudah ada --}}
            @include('concerts._form')

            {{-- Bagian Tambah Petugas Sekaligus (Opsional atau Wajib) --}}
            <div class="rounded-xl border border-blue-800/60 bg-navy-950/70 p-5 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-white">Akun Petugas Lapangan</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Anda bisa mendaftarkan lebih dari 1 petugas untuk konser
                            ini.</p>
                    </div>
                    <button type="button" id="add-petugas-btn"
                        class="rounded-lg bg-blue-600/20 hover:bg-blue-600/30 border border-blue-500/40 px-3 py-1.5 text-xs font-semibold text-blue-300 transition">
                        + Baris Petugas
                    </button>
                </div>

                <!-- Container daftar input petugas -->
                <div id="petugas-container" class="space-y-4">
                    <div
                        class="petugas-row grid grid-cols-1 sm:grid-cols-3 gap-3 p-3 rounded-xl border border-blue-900/50 bg-navy-900/50 relative">
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-300 mb-1">Nama Petugas</label>
                            <input type="text" name="petugas[0][name]"
                                class="w-full rounded-lg border border-blue-900/80 bg-navy-950 px-3 py-2 text-xs text-white placeholder-slate-500 focus:border-blue-500 focus:outline-none"
                                placeholder="Nama Petugas">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-300 mb-1">Email Petugas</label>
                            <input type="email" name="petugas[0][email]"
                                class="w-full rounded-lg border border-blue-900/80 bg-navy-950 px-3 py-2 text-xs text-white placeholder-slate-500 focus:border-blue-500 focus:outline-none"
                                placeholder="email@petugas.com">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-300 mb-1">Password</label>
                            <input type="password" name="petugas[0][password]"
                                class="w-full rounded-lg border border-blue-900/80 bg-navy-950 px-3 py-2 text-xs text-white placeholder-slate-500 focus:border-blue-500 focus:outline-none"
                                placeholder="Min. 8 karakter">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Script kecil untuk menambah baris input petugas -->
            <script>
                let petugasIndex = 1;
                document.getElementById('add-petugas-btn').addEventListener('click', function () {
                    const container = document.getElementById('petugas-container');
                    const row = document.createElement('div');
                    row.className = 'petugas-row grid grid-cols-1 sm:grid-cols-3 gap-3 p-3 rounded-xl border border-blue-900/50 bg-navy-900/50 relative';
                    row.innerHTML = `
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-300 mb-1">Nama Petugas</label>
                            <input type="text" name="petugas[${petugasIndex}][name]"
                                class="w-full rounded-lg border border-blue-900/80 bg-navy-950 px-3 py-2 text-xs text-white placeholder-slate-500 focus:border-blue-500 focus:outline-none"
                                placeholder="Nama Petugas">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-300 mb-1">Email Petugas</label>
                            <input type="email" name="petugas[${petugasIndex}][email]"
                                class="w-full rounded-lg border border-blue-900/80 bg-navy-950 px-3 py-2 text-xs text-white placeholder-slate-500 focus:border-blue-500 focus:outline-none"
                                placeholder="email@petugas.com">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-300 mb-1">Password</label>
                            <input type="password" name="petugas[${petugasIndex}][password]"
                                class="w-full rounded-lg border border-blue-900/80 bg-navy-950 px-3 py-2 text-xs text-white placeholder-slate-500 focus:border-blue-500 focus:outline-none"
                                placeholder="Min. 8 karakter">
                        </div>
                    `;
                    container.appendChild(row);
                    petugasIndex++;
                });
            </script>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                    class="rounded-xl bg-blue-600 hover:bg-blue-500 px-5 py-2.5 text-sm font-semibold text-white transition shadow-lg shadow-blue-600/25">
                    Simpan Konser & Petugas
                </button>
                <a href="{{ url('/event/dashboard') }}"
                    class="rounded-xl border border-slate-700 hover:bg-navy-800 px-4 py-2.5 text-sm font-medium text-slate-300 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection