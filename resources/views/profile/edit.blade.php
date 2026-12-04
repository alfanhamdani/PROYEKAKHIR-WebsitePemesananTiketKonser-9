@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
    <div class="max-w-3xl mx-auto space-y-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white">Pengaturan Profil</h1>
            <p class="text-xs sm:text-sm text-slate-400 mt-1">Kelola informasi akun dan keamanan password Anda.</p>
        </div>

        <!-- Form Update Nama & Email -->
        <div class="rounded-2xl border border-blue-800/50 bg-navy-900/90 p-6 shadow-lg shadow-black/25">
            <h2 class="text-lg font-bold text-white mb-1">Informasi Pribadi</h2>
            <p class="text-xs text-slate-400 mb-5">Perbarui nama tampilan atau alamat email akun Anda.</p>

            @if (session('status_profile'))
                <div
                    class="mb-4 rounded-xl border border-emerald-500/40 bg-emerald-500/10 px-4 py-3 text-xs font-medium text-emerald-300">
                    {{ session('status_profile') }}
                </div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-300 mb-1.5">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                        class="w-full rounded-xl border border-blue-800/70 bg-navy-950 px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:border-blue-500 focus:outline-none">
                    @error('name')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-300 mb-1.5">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                        class="w-full rounded-xl border border-blue-800/70 bg-navy-950 px-3.5 py-2.5 text-sm text-white placeholder-slate-500 focus:border-blue-500 focus:outline-none">
                    @error('email')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2">
                    <button type="submit"
                        class="rounded-xl bg-blue-600 hover:bg-blue-500 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        <!-- Form Ubah Password -->
        <div class="rounded-2xl border border-blue-800/50 bg-navy-900/90 p-6 shadow-lg shadow-black/25">
            <h2 class="text-lg font-bold text-white mb-1">Ubah Password</h2>
            <p class="text-xs text-slate-400 mb-5">Pastikan menggunakan password yang kuat dan tidak mudah ditebak.</p>

            @if (session('status_password'))
                <div
                    class="mb-4 rounded-xl border border-emerald-500/40 bg-emerald-500/10 px-4 py-3 text-xs font-medium text-emerald-300">
                    {{ session('status_password') }}
                </div>
            @endif

            <form method="POST" action="{{ route('profile.password') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="block text-xs font-semibold text-slate-300 mb-1.5">Password Saat
                        Ini</label>
                    <input type="password" id="current_password" name="current_password" required
                        class="w-full rounded-xl border border-blue-800/70 bg-navy-950 px-3.5 py-2.5 text-sm text-white focus:border-blue-500 focus:outline-none">
                    @error('current_password')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-300 mb-1.5">Password Baru</label>
                    <input type="password" id="password" name="password" required
                        class="w-full rounded-xl border border-blue-800/70 bg-navy-950 px-3.5 py-2.5 text-sm text-white focus:border-blue-500 focus:outline-none">
                    @error('password')
                        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-300 mb-1.5">Konfirmasi
                        Password Baru</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                        class="w-full rounded-xl border border-blue-800/70 bg-navy-950 px-3.5 py-2.5 text-sm text-white focus:border-blue-500 focus:outline-none">
                </div>

                <div class="pt-2">
                    <button type="submit"
                        class="rounded-xl bg-blue-600 hover:bg-blue-500 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition">
                        Perbarui Password
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection