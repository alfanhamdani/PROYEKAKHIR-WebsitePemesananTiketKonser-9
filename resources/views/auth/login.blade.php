@extends('layouts.app')

@section('title', 'Masuk Akun')

@section('content')
    <div class="max-w-md mx-auto my-6 rounded-3xl border border-blue-800/60 bg-navy-900/90 p-7 sm:p-8 shadow-2xl shadow-blue-950/60">
        <div class="text-center mb-6">
            <span class="inline-flex items-center gap-2 rounded-full border border-blue-400/30 bg-blue-500/10 px-3 py-1 text-xs font-semibold text-blue-300 mb-3">
                <i class="fa-solid fa-lock"></i> Portal Akses Concertify
            </span>
            <h1 class="text-2xl font-bold text-white">Masuk ke Akun</h1>
            <p class="text-xs text-slate-400 mt-1">Gunakan email akun tetap (Admin, Petugas, Event, User) atau akun pembeli kamu.</p>
        </div>

        <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1.5">Email</label>
                <input type="email"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="contoh: user@concertify.test"
                       required
                       autofocus
                       class="w-full rounded-xl border border-blue-800/70 bg-navy-950 px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:border-blue-500 focus:outline-none">
                @error('email')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1.5">Password</label>
                <input type="password"
                       name="password"
                       placeholder="••••••••"
                       required
                       class="w-full rounded-xl border border-blue-800/70 bg-navy-950 px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:border-blue-500 focus:outline-none">
                @error('password')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between text-xs text-slate-400">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-blue-700 bg-navy-950 text-blue-600 focus:ring-blue-500">
                    <span>Ingat saya</span>
                </label>
            </div>

            <button type="submit" class="w-full rounded-xl bg-blue-600 hover:bg-blue-500 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/30 transition">
                Masuk Sekarang
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-blue-900/60 text-center text-xs text-slate-400">
            Belum punya akun untuk pesan tiket?
            <a href="{{ route('register') }}" class="font-semibold text-blue-400 hover:text-blue-300 ml-1">
                Daftar Pembeli Baru
            </a>
        </div>
    </div>
@endsection