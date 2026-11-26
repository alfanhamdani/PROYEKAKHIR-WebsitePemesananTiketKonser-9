<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran QRIS — Concertify</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: {
                        navy: { 800: '#102347', 900: '#0b1730', 950: '#060d1d' }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-navy-950 text-slate-100 font-sans antialiased min-h-screen py-10 px-4">
    <div class="max-w-xl mx-auto rounded-3xl border border-blue-800/70 bg-navy-900 p-6 sm:p-8 shadow-2xl">
        <div class="flex items-center justify-between border-b border-blue-900/70 pb-4 mb-6">
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-blue-400">Pembayaran Tiket</div>
                <h1 class="text-xl font-extrabold text-white mt-0.5">Scan QRIS Concertify</h1>
            </div>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-600/20 border border-blue-500/40 px-3 py-1 text-xs font-bold text-blue-300">
                <i class="fa-solid fa-qrcode"></i> QRIS ONLY
            </span>
        </div>

        {{-- Ringkasan Pesanan --}}
        <div class="rounded-2xl border border-blue-900/80 bg-navy-950/80 p-4 mb-6 space-y-2 text-xs">
            <div class="flex justify-between">
                <span class="text-slate-400">Konser</span>
                <span class="font-semibold text-white">{{ $booking->concert->title ?? '-' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-400">Kategori</span>
                <span class="font-semibold text-blue-300">{{ $booking->ticketCategory->name ?? '-' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-400">Jumlah Tiket</span>
                <span class="font-semibold text-white">{{ $booking->quantity ?? 1 }} tiket</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-400">Metode Pembayaran</span>
                <span class="font-bold text-emerald-300">QRIS</span>
            </div>
            <div class="border-t border-blue-900/70 pt-2.5 flex justify-between items-baseline">
                <span class="text-slate-300 font-semibold">Total Bayar</span>
                <span class="text-lg font-extrabold text-blue-300">
                    Rp {{ number_format($totalAmount, 0, ',', '.') }}
                </span>
            </div>
        </div>

        {{-- Kotak QR Code QRIS --}}
        <div class="rounded-2xl bg-white text-navy-950 p-6 text-center mb-6">
            <div class="text-xs font-extrabold tracking-widest uppercase text-slate-600 mb-3">
                QRIS — Scan Pakai E-Wallet / M-Banking
            </div>
            <div id="qris-code" class="flex justify-center mb-3"></div>
            <div class="text-xs font-bold text-slate-800">Kode Pesanan: {{ $ticketCode }}</div>
            <div class="text-[11px] text-slate-500 mt-1">
                Nominal: Rp {{ number_format($totalAmount, 0, ',', '.') }}
            </div>
        </div>

        {{-- Konfirmasi Pembayaran QRIS --}}
        <form action="{{ route('bookings.payment.confirm', $booking) }}" method="POST" class="space-y-3">
            @csrf
            <button type="submit"
                    class="w-full rounded-xl bg-blue-600 hover:bg-blue-500 py-3 text-sm font-bold text-white shadow-lg shadow-blue-600/30 transition">
                Saya Sudah Bayar via QRIS
            </button>
            <a href="{{ route('bookings.index') }}"
               class="block w-full text-center rounded-xl border border-blue-800/80 hover:bg-navy-800 py-2.5 text-xs font-semibold text-slate-300 transition">
                Kembali ke Daftar Pesanan
            </a>
        </form>
    </div>

    <script>
        (function () {
            if (typeof QRCode !== 'undefined') {
                new QRCode(document.getElementById('qris-code'), {
                    text: @json($qrisPayload),
                    width: 190,
                    height: 190,
                    colorDark: '#060d1d',
                    colorLight: '#ffffff',
                    correctLevel: QRCode.CorrectLevel.H
                });
            }
        })();
    </script>
</body>
</html>