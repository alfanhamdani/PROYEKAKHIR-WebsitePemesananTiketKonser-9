@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    @php
        $allUsers = $users ?? \App\Models\User::latest()->get();
        $allConcerts = $concerts ?? \App\Models\Concert::with('ticketCategories')->latest()->get();
        $allBookings = $bookings ?? \App\Models\Booking::latest()->get();

        $serviceFee = (int) ($serviceFee ?? \Illuminate\Support\Facades\Cache::get('concertify.service_fee', 5000));
        $serviceFeeType = $serviceFeeType ?? \Illuminate\Support\Facades\Cache::get('concertify.service_fee_type', 'flat');
    @endphp

    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-1.5 rounded-full border border-blue-700/60 bg-blue-950/80 px-3 py-1 text-xs font-semibold text-blue-300 mb-2">
                <i class="fa-solid fa-shield-halved"></i> Dashboard Admin
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white">Pusat Kendali Concertify</h1>
            <p class="text-xs text-slate-400 mt-1">Kelola biaya layanan, data konser, kuota kategori Reguler/VIP/VVIP, serta pantau pengguna &amp; pesanan.</p>
        </div>

        {{-- Tombol Tambah Konser hanya muncul jika role adalah event (EO), admin tidak bisa --}}
        @if (strtolower((string) auth()->user()?->role) === 'event')
            <a href="{{ route('concerts.create') }}"
               class="rounded-xl bg-blue-600 hover:bg-blue-500 px-4 py-2.5 text-xs font-bold text-white shadow-lg shadow-blue-600/25 transition">
                + Tambah Konser Baru
            </a>
        @endif
    </div>

    @if (session('success'))
        <div class="mb-5 rounded-2xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="mb-5 rounded-2xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-300">
            {{ session('error') }}
        </div>
    @endif

    {{-- Statistik Ringkas --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <div class="rounded-2xl border border-blue-800/60 bg-navy-900/90 p-5 shadow-lg">
            <div class="text-xs text-slate-400">Total Konser Terdaftar</div>
            <div class="text-2xl font-extrabold text-white mt-1">{{ $allConcerts->count() }}</div>
        </div>
        <div class="rounded-2xl border border-blue-800/60 bg-navy-900/90 p-5 shadow-lg">
            <div class="text-xs text-slate-400">Total Akun Pengguna</div>
            <div class="text-2xl font-extrabold text-blue-300 mt-1">{{ $allUsers->count() }}</div>
        </div>
        <div class="rounded-2xl border border-blue-800/60 bg-navy-900/90 p-5 shadow-lg">
            <div class="text-xs text-slate-400">Total Transaksi / Booking</div>
            <div class="text-2xl font-extrabold text-emerald-300 mt-1">{{ $allBookings->count() }}</div>
        </div>
        <div class="rounded-2xl border border-blue-800/60 bg-navy-900/90 p-5 shadow-lg">
            <div class="text-xs text-slate-400">Biaya Layanan Aktif</div>
            <div class="text-2xl font-extrabold text-cyan-300 mt-1">
                @if ($serviceFeeType === 'percent')
                    {{ $serviceFee }}%
                @else
                    Rp {{ number_format($serviceFee, 0, ',', '.') }}
                @endif
            </div>
        </div>
    </div>

    {{-- Pengaturan Biaya Layanan --}}
    <div id="biaya-layanan" class="rounded-2xl border border-blue-800/60 bg-navy-900/90 p-6 shadow-xl mb-8">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <div>
                <h2 class="text-lg font-bold text-white">Pengaturan Biaya Layanan</h2>
                <p class="text-xs text-slate-400 mt-0.5">Atur biaya layanan transaksi pemesanan tiket (nominal Rupiah atau persentase).</p>
            </div>
            <span class="rounded-full border border-cyan-500/40 bg-cyan-950/50 px-3 py-1 text-xs font-semibold text-cyan-300">
                Aktif: {{ $serviceFeeType === 'percent' ? $serviceFee . '% per transaksi' : 'Rp ' . number_format($serviceFee, 0, ',', '.') }}
            </span>
        </div>

        <form action="{{ route('admin.service-fee.update') }}"
              method="POST"
              class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
            @csrf
            @method('PATCH')

            <div>
                <label for="service_fee_type" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
                    Tipe Biaya Layanan
                </label>
                <select id="service_fee_type"
                        name="service_fee_type"
                        class="w-full rounded-xl border border-blue-800/80 bg-navy-950 px-3.5 py-2.5 text-xs text-white focus:border-blue-500 focus:outline-none">
                    <option value="flat" @selected(old('service_fee_type', $serviceFeeType) === 'flat')>Nominal Tetap (Rp)</option>
                    <option value="percent" @selected(old('service_fee_type', $serviceFeeType) === 'percent')>Persentase (%)</option>
                </select>
            </div>

            <div>
                <label for="service_fee" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
                    Nilai Biaya Layanan
                </label>
                <input id="service_fee"
                       type="number"
                       name="service_fee"
                       min="0"
                       step="1"
                       value="{{ old('service_fee', $serviceFee) }}"
                       placeholder="Contoh: 5000"
                       class="w-full rounded-xl border border-blue-800/80 bg-navy-950 px-3.5 py-2.5 text-xs text-white placeholder-slate-500 focus:border-blue-500 focus:outline-none">
                @error('service_fee')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <button type="submit"
                        class="w-full sm:w-auto rounded-xl bg-blue-600 hover:bg-blue-500 px-5 py-2.5 text-xs font-bold text-white shadow-lg shadow-blue-600/25 transition">
                    <i class="fa-solid fa-floppy-disk mr-1.5"></i> Simpan Biaya Layanan
                </button>
            </div>
        </form>
    </div>

    {{-- Daftar Konser Terbaru --}}
    <div class="rounded-2xl border border-blue-800/60 bg-navy-900/90 p-6 shadow-xl mb-8">
        <div class="flex items-center justify-between gap-3 mb-4">
            <h2 class="text-lg font-bold text-white">Daftar Konser Terbaru</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-blue-900/80 text-slate-400 uppercase tracking-wider text-[11px]">
                        <th class="py-3 px-3">Konser</th>
                        <th class="py-3 px-3">Venue</th>
                        <th class="py-3 px-3">Status</th>
                        <th class="py-3 px-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-blue-900/50 text-slate-200">
                    @forelse ($allConcerts as $concert)
                        <tr class="hover:bg-navy-950/50 transition">
                            <td class="py-3 px-3">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $concert->photoUrl() }}"
                                         alt="{{ $concert->title }}"
                                         class="w-12 h-12 rounded-lg object-cover object-top border border-blue-800/70 shrink-0">
                                    <div>
                                        <div class="font-bold text-white">{{ $concert->title }}</div>
                                        <div class="text-[11px] text-slate-400">{{ $concert->artist }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-3 text-slate-300">{{ $concert->venue }}</td>
                            <td class="py-3 px-3">
                                @if ($concert->is_published ?? true)
                                    <span class="inline-block rounded-full bg-emerald-500/15 border border-emerald-500/40 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-300">
                                        Published
                                    </span>
                                @else
                                    <span class="inline-block rounded-full bg-slate-500/15 border border-slate-500/40 px-2.5 py-0.5 text-[11px] font-semibold text-slate-300">
                                        Draft
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-right whitespace-nowrap">
                                <a href="{{ route('concerts.show', $concert) }}"
                                   class="text-blue-300 hover:text-blue-200 font-semibold mr-3">
                                    Detail
                                </a>
                                @if (in_array(strtolower((string) auth()->user()?->role), ['admin', 'event'], true))
                                    <a href="{{ route('concerts.edit', $concert) }}"
                                       class="text-amber-300 hover:text-amber-200 font-semibold mr-3">
                                        Edit
                                    </a>
                                    <form action="{{ route('concerts.destroy', $concert) }}"
                                          method="POST"
                                          class="inline"
                                          onsubmit="return confirm('Hapus konser ini beserta kategori tiketnya?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-400 hover:text-rose-300 font-semibold">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-6 text-center text-slate-400">Belum ada data konser.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Kelola Pengguna --}}
    <div id="kelola-pengguna" class="rounded-2xl border border-blue-800/60 bg-navy-900/90 p-6 shadow-xl">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
            <div>
                <h2 class="text-lg font-bold text-white">Kelola Pengguna</h2>
                <p class="text-xs text-slate-400 mt-0.5">Atur peran akun (Admin, Event/EO, Petugas, User) atau hapus pengguna.</p>
            </div>
            <span class="rounded-full border border-blue-700/70 bg-blue-950/80 px-3 py-1 text-xs font-semibold text-blue-300">
                Total: {{ $allUsers->count() }} Pengguna
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-blue-900/80 text-slate-400 uppercase tracking-wider text-[11px]">
                        <th class="py-3 px-3">Nama</th>
                        <th class="py-3 px-3">Email</th>
                        <th class="py-3 px-3">Role Saat Ini</th>
                        <th class="py-3 px-3">Ubah Role</th>
                        <th class="py-3 px-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-blue-900/50 text-slate-200">
                    @forelse ($allUsers as $item)
                        <tr class="hover:bg-navy-950/50 transition">
                            <td class="py-3 px-3 font-semibold text-white">
                                {{ $item->name }}
                                @if ((int) $item->id === (int) auth()->id())
                                    <span class="ml-1.5 rounded-full bg-blue-600/25 border border-blue-500/40 px-2 py-0.5 text-[10px] text-blue-300">Anda</span>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-slate-300">{{ $item->email }}</td>
                            <td class="py-3 px-3">
                                @php
                                    $roleBadge = match (strtolower((string) $item->role)) {
                                        'admin' => 'bg-rose-500/15 text-rose-300 border-rose-500/40',
                                        'event' => 'bg-purple-500/15 text-purple-300 border-purple-500/40',
                                        'petugas' => 'bg-amber-500/15 text-amber-300 border-amber-500/40',
                                        default => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/40',
                                    };
                                @endphp
                                <span class="inline-block rounded-full border px-2.5 py-0.5 text-[11px] font-semibold uppercase {{ $roleBadge }}">
                                    {{ $item->role ?? 'user' }}
                                </span>
                            </td>
                            <td class="py-3 px-3">
                                @if ((int) $item->id !== (int) auth()->id())
                                    <form action="{{ route('admin.users.role', $item) }}" method="POST" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role" class="rounded-lg border border-blue-800/80 bg-navy-950 px-2.5 py-1.5 text-xs text-white focus:border-blue-500 focus:outline-none">
                                            @foreach (['user' => 'User', 'petugas' => 'Petugas', 'event' => 'Event (EO)', 'admin' => 'Admin'] as $val => $label)
                                                <option value="{{ $val }}" @selected(strtolower((string) $item->role) === $val)>
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="rounded-lg bg-blue-600 hover:bg-blue-500 px-3 py-1.5 text-xs font-semibold text-white transition">
                                            Simpan
                                        </button>
                                    </form>
                                @else
                                    <span class="text-[11px] text-slate-500">Akun aktif</span>
                                @endif
                            </td>
                            <td class="py-3 px-3 text-right">
                                @if ((int) $item->id !== (int) auth()->id())
                                    <form action="{{ route('admin.users.destroy', $item) }}"
                                          method="POST"
                                          class="inline"
                                          onsubmit="return confirm('Hapus pengguna {{ $item->name }} secara permanen?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="rounded-lg border border-rose-500/40 bg-rose-500/10 hover:bg-rose-500/20 px-3 py-1.5 text-xs font-semibold text-rose-300 transition">
                                            <i class="fa-solid fa-trash mr-1"></i> Hapus
                                        </button>
                                    </form>
                                @else
                                    <span class="text-[11px] text-slate-500">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-slate-400">Belum ada data pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection