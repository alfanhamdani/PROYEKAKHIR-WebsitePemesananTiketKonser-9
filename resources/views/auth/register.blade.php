@extends('layouts.app')

@section('title', 'Daftar Pembeli Konser')

@section('content')
    <div class="max-w-md mx-auto my-6 rounded-3xl border border-blue-800/60 bg-navy-900/90 p-7 sm:p-8 shadow-2xl shadow-blue-950/60">
        <div class="text-center mb-6">
            <span class="inline-flex items-center gap-2 rounded-full border border-cyan-400/30 bg-cyan-500/10 px-3 py-1 text-xs font-semibold text-cyan-300 mb-3">
                <i class="fa-solid fa-user-plus"></i> Registrasi Pengguna Konser
            </span>
            <h1 class="text-2xl font-bold text-white">Buat Akun Pembeli</h1>
            <p class="text-xs text-slate-400 mt-1">Daftar sekali untuk memesan tiket Reguler, VIP, atau VVIP dan menyimpan E-Ticket kamu.</p>
        </div>

        <form method="POST" action="{{ route('register.post') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1.5">Nama Lengkap</label>
                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       placeholder="Masukkan nama lengkap"
                       required
                       autofocus
                       class="w-full rounded-xl border border-blue-800/70 bg-navy-950 px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:border-blue-500 focus:outline-none">
                @error('name')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1.5">Email</label>
                <input type="email"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="nama@email.com"
                       required
                       class="w-full rounded-xl border border-blue-800/70 bg-navy-950 px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:border-blue-500 focus:outline-none">
                @error('email')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1.5">Password</label>
                <input type="password"
                       name="password"
                       placeholder="Minimal 8 karakter"
                       required
                       class="w-full rounded-xl border border-blue-800/70 bg-navy-950 px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:border-blue-500 focus:outline-none">
                @error('password')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1.5">Konfirmasi Password</label>
                <input type="password"
                       name="password_confirmation"
                       placeholder="Ulangi password"
                       required
                       class="w-full rounded-xl border border-blue-800/70 bg-navy-950 px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:border-blue-500 focus:outline-none">
            </div>

            <button type="submit" class="w-full rounded-xl bg-blue-600 hover:bg-blue-500 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/30 transition">
                Daftar & Lanjutkan
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-blue-900/60 text-center text-xs text-slate-400">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-semibold text-blue-400 hover:text-blue-300 ml-1">
                Masuk di sini
            </a>
        </div>
    </div>
@endsectionsu