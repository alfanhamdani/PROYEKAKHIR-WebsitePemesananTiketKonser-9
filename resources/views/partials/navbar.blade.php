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
                @php
                    $userRole = strtolower((string) auth()->user()?->role);
                @endphp

                @if (auth()->check() && in_array($userRole, ['admin', 'event', 'petugas']))
                    <a href="{{ route(auth()->user()->dashboardRouteName()) }}"
                        class="rounded-xl bg-blue-600/20 border border-blue-500/40 hover:bg-blue-600/30 px-3.5 py-2 text-xs font-semibold text-blue-300 transition">
                        Dashboard {{ ucfirst(auth()->user()->role) }}
                    </a>
                @endif

                @if (auth()->user()->role === 'user')
                    <a href="{{ route('bookings.index') }}"
                        class="rounded-xl border border-blue-800/70 hover:bg-navy-800 px-3.5 py-2 text-xs font-medium text-slate-200 transition">
                        Tiket Saya
                    </a>
                @endif

                <!-- Tautan Profil Pengguna dengan Ikon -->
                <a href="{{ route('profile.edit') }}"
                    class="inline-flex items-center gap-2 rounded-xl border border-blue-800/70 bg-navy-900/80 hover:bg-navy-800 px-3 py-1.5 text-xs font-semibold text-slate-200 transition">
                    <div
                        class="w-6 h-6 rounded-full bg-blue-600/30 border border-blue-500/50 flex items-center justify-center text-blue-300 text-[10px]">
                        <i class="fa-solid fa-user"></i>
                    </div>
                    <span class="max-w-[100px] sm:max-w-[140px] truncate">{{ auth()->user()->name }}</span>
                </a>

                <!-- Tombol Logout -->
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