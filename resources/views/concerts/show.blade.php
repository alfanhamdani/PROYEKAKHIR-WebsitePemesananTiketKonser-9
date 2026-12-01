@extends('layouts.app')

@section('title', $concert->title)

@section('content')
    @php
        $userRole = strtolower((string) auth()->user()?->role);
        $canBook = !auth()->check() || $userRole === 'user';

        // Menentukan URL tombol kembali berdasarkan role
        $backUrl = route('concerts.index'); // Default untuk user / tamu
        $backText = 'Kembali ke Daftar Konser';

        if ($userRole === 'admin') {
            // Sesuaikan route dashboard admin Anda jika berbeda (misal: route('admin.dashboard'))
            $backUrl = url('/admin/dashboard');
            $backText = 'Kembali ke Dashboard Admin';
        } elseif ($userRole === 'event') {
            $backUrl = url('/event/dashboard');
            $backText = 'Kembali ke Dashboard Event';
        }
    @endphp

    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ $backUrl }}" class="text-sm text-blue-300 hover:text-blue-200 transition">
            &larr; {{ $backText }}
        </a>
    </div>

    <div class="grid grid-cols-1 {{ $canBook ? 'lg:grid-cols-3' : 'lg:grid-cols-1' }} gap-6">
        <div class="{{ $canBook ? 'lg:col-span-2' : 'lg:col-span-1' }} space-y-6">
            <div class="rounded-2xl border border-blue-800/50 bg-navy-900/90 p-6 shadow-xl">
                <div
                    class="inline-flex items-center gap-2 rounded-full border border-blue-700/50 bg-blue-500/10 px-3 py-1 text-xs font-semibold text-blue-200 mb-3">
                    <span>{{ $concert->artist }}</span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-bold text-white mb-4">{{ $concert->title }}</h1>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm text-slate-300 mb-5">
                    <div class="rounded-xl border border-blue-900/60 bg-navy-950/70 p-3.5">
                        <div class="text-xs text-slate-400 mb-0.5">Jadwal Konser</div>
                        <div class="font-semibold text-white">{{ optional($concert->event_date)->format('d M Y, H:i') }} WIB
                        </div>
                    </div>
                    <div class="rounded-xl border border-blue-900/60 bg-navy-950/70 p-3.5">
                        <div class="text-xs text-slate-400 mb-0.5">Lokasi / Venue</div>
                        <div class="font-semibold text-white">{{ $concert->venue }}</div>
                    </div>
                </div>

                @if ($concert->description)
                    <p class="text-sm text-slate-300 leading-relaxed">{{ $concert->description }}</p>
                @endif
            </div>

            <div class="rounded-2xl border border-blue-800/50 bg-navy-900/90 p-6">
                <h2 class="text-lg font-bold text-white mb-1">Kategori Tiket (Tanpa Nomor Kursi)</h2>
                <p class="text-xs text-slate-400 mb-4">Akses zona berdiri/festival sesuai kategori Reguler, VIP, dan VVIP.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    @forelse ($concert->ticketCategories as $category)
                        <div class="rounded-xl border border-blue-800/60 bg-navy-950/80 p-4">
                            <div class="flex items-center justify-between mb-2">
                                <span class="font-bold text-blue-300 text-sm">{{ $category->name }}</span>
                                <span class="text-xs text-slate-400">Sisa {{ $category->available_quota }}</span>
                            </div>
                            <div class="text-lg font-bold text-emerald-400">
                                Rp {{ number_format($category->price, 0, ',', '.') }}
                            </div>
                            <div class="text-[11px] text-slate-400 mt-1">
                                Total kuota: {{ $category->total_quota }} tiket
                            </div>
                        </div>
                    @empty
                        <p class="col-span-3 text-sm text-slate-400">Kategori tiket belum tersedia.</p>
                    @endforelse
                </div>
            </div>
        </div>

        @if ($canBook)
            <div class="lg:col-span-1">
                <div class="rounded-2xl border border-blue-800/50 bg-navy-900/90 p-6 shadow-xl sticky top-6">
                    <h2 class="text-lg font-bold text-white mb-1">Pesan Tiket Konser</h2>
                    <p class="text-xs text-slate-400 mb-4">Pembayaran hanya tersedia melalui QRIS.</p>

                    @auth
                        <form id="booking-form" action="{{ route('bookings.store') }}" method="POST" class="space-y-4">
                            @csrf
                            <input type="hidden" name="concert_id" value="{{ $concert->id }}">
                            <input type="hidden" name="payment_method" value="QRIS">

                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
                                    Kategori Tiket
                                </label>
                                <select id="ticket_category_id" name="ticket_category_id"
                                    class="w-full rounded-xl border bg-navy-950 px-3.5 py-2.5 text-sm text-white focus:outline-none {{ $errors->has('ticket_category_id') ? 'border-rose-500' : 'border-blue-800/70 focus:border-blue-500' }}">
                                    <option value="" data-price="0" data-name="-">-- Pilih Kategori --</option>
                                    @foreach ($concert->ticketCategories as $category)
                                        <option value="{{ $category->id }}" data-price="{{ (int) $category->price }}"
                                            data-name="{{ $category->name }}" @selected(old('ticket_category_id') == $category->id)
                                            @disabled($category->available_quota < 1)>
                                            {{ $category->name }} — Rp {{ number_format($category->price, 0, ',', '.') }} (Sisa:
                                            {{ $category->available_quota }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('ticket_category_id')
                                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
                                    Jumlah Tiket (Maks. 4 Tiket)
                                </label>
                                <input id="quantity" type="number" name="quantity" min="1" max="4" value="{{ old('quantity', 1) }}"
                                    class="w-full rounded-xl border bg-navy-950 px-3.5 py-2.5 text-sm text-white focus:outline-none {{ $errors->has('quantity') ? 'border-rose-500' : 'border-blue-800/70 focus:border-blue-500' }}">
                                @error('quantity')
                                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Metode Pembayaran: Hanya QRIS + QR Code --}}
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">
                                    Metode Pembayaran
                                </label>
                                <div
                                    class="rounded-xl border border-blue-500/50 bg-blue-950/40 p-3 flex items-center justify-between">
                                    <div class="flex items-center gap-2.5">
                                        <span
                                            class="w-8 h-8 rounded-lg bg-blue-600/20 border border-blue-500/40 flex items-center justify-center text-blue-300">
                                            <i class="fa-solid fa-qrcode"></i>
                                        </span>
                                        <div>
                                            <div class="text-xs font-bold text-white">QRIS</div>
                                            <div class="text-[11px] text-slate-400">Scan QR Code pembayaran</div>
                                        </div>
                                    </div>
                                    <span
                                        class="rounded-full bg-emerald-500/15 border border-emerald-500/40 px-2.5 py-0.5 text-[10px] font-bold text-emerald-300">
                                        AKTIF
                                    </span>
                                </div>
                            </div>

                            {{-- Kotak QR Code QRIS --}}
                            <div class="rounded-2xl border border-blue-800/70 bg-white p-4 text-center text-navy-950">
                                <div class="text-[11px] font-extrabold uppercase tracking-wider text-slate-600 mb-2">
                                    QR Code Pembayaran QRIS
                                </div>
                                <div id="qris-payment-qr" class="flex justify-center my-2"></div>
                                <div id="qris-summary-text" class="text-xs font-bold text-slate-800 mt-2">
                                    Total Bayar: Rp 0
                                </div>
                                <div class="text-[10px] text-slate-500 mt-0.5">
                                    Scan QR Code saat menyelesaikan pembayaran
                                </div>
                            </div>

                            <button type="submit"
                                class="w-full rounded-xl bg-blue-600 hover:bg-blue-500 px-4 py-3 text-sm font-semibold text-white transition shadow-lg shadow-blue-950/50">
                                Konfirmasi &amp; Pesan Tiket (QRIS)
                            </button>
                        </form>
                    @else
                        <div class="rounded-xl border border-blue-800/60 bg-navy-950/80 p-4 text-center space-y-3">
                            <p class="text-xs text-slate-300">Silakan login sebagai pengguna untuk memesan tiket konser ini.</p>
                            <a href="{{ route('login') }}"
                                class="inline-block rounded-xl bg-blue-600 hover:bg-blue-500 px-4 py-2 text-xs font-semibold text-white transition">
                                Login Sekarang
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        @endif
    </div>

    @if ($canBook)
        @auth
            <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
            <script>
                (function () {
                    const selectEl = document.getElementById('ticket_category_id');
                    const qtyEl = document.getElementById('quantity');
                    const qrContainer = document.getElementById('qris-payment-qr');
                    const summaryEl = document.getElementById('qris-summary-text');

                    if (!selectEl || !qtyEl || !qrContainer) return;

                    let qrInstance = null;
                    const ADMIN_FEE_PER_TICKET = 5000; // Biaya layanan per tiket (masuk ke Admin)

                    function formatRupiah(num) {
                        return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
                    }

                    function renderQris() {
                        const opt = selectEl.options[selectEl.selectedIndex];
                        const price = parseInt(opt ? (opt.getAttribute('data-price') || '0') : '0', 10);
                        const catName = opt ? (opt.getAttribute('data-name') || '-') : '-';
                        let qty = parseInt(qtyEl.value || '1', 10);
                        if (isNaN(qty) || qty < 1) qty = 1;
                        if (qty > 4) {
                            qty = 4;
                            qtyEl.value = 4;
                        }

                        const ticketTotal = price * qty;
                        const adminFeeTotal = ADMIN_FEE_PER_TICKET * qty;
                        const grandTotal = ticketTotal + adminFeeTotal;

                        if (summaryEl) {
                            summaryEl.innerHTML = `
                                            <div class="text-[11px] text-slate-600">Tiket: ${formatRupiah(ticketTotal)} + Biaya Layanan: ${formatRupiah(adminFeeTotal)}</div>
                                            <div class="text-sm font-extrabold text-slate-900 mt-0.5">Total Bayar: ${formatRupiah(grandTotal)}</div>
                                        `;
                        }

                        const payload = JSON.stringify({
                            method: 'QRIS',
                            concert: @json($concert->title),
                            category: catName,
                            qty: qty,
                            ticket_total: ticketTotal,
                            admin_fee: adminFeeTotal,
                            total: grandTotal
                        });

                        qrContainer.innerHTML = '';
                        if (typeof QRCode !== 'undefined') {
                            qrInstance = new QRCode(qrContainer, {
                                text: payload,
                                width: 156,
                                height: 156,
                                colorDark: '#060d1d',
                                colorLight: '#ffffff',
                                correctLevel: QRCode.CorrectLevel.M
                            });
                        }
                    }

                    selectEl.addEventListener('change', renderQris);
                    qtyEl.addEventListener('input', renderQris);
                    renderQris();
                })();
            </script>
        @endauth
    @endif
@endsection