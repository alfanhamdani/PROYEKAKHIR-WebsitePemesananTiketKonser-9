@extends('layouts.app')

@section('title', 'Dashboard Petugas')

@section('content')
    <div class="mb-8">
        <span
            class="inline-flex items-center gap-2 rounded-full border border-cyan-400/30 bg-cyan-500/10 px-3 py-1 text-xs font-semibold text-cyan-300 mb-2">
            <i class="fa-solid fa-qrcode"></i> Portal Petugas Lapangan
        </span>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-white">Scanner & Riwayat Tiket Masuk</h1>
        <p class="text-sm text-slate-400 mt-1">Lakukan pemindaian QR Code tiket melalui kamera atau unggah gambar QR Code
            pengunjung.</p>
    </div>

    <!-- BOX UTAMA: SCANNER & UPLOAD GAMBAR -->
    <div class="rounded-2xl border border-blue-800/60 bg-navy-900/90 p-6 sm:p-8 mb-8 text-center space-y-4">
        <div
            class="mx-auto w-16 h-16 rounded-2xl bg-cyan-500/10 border border-cyan-500/30 flex items-center justify-center text-cyan-300 text-2xl">
            <i class="fa-solid fa-camera"></i>
        </div>
        <div>
            <h2 class="text-lg font-bold text-white">Scan QR Code Tiket Pengunjung</h2>
            <p class="text-xs text-slate-400 max-w-md mx-auto mt-1">Gunakan kamera secara langsung atau pilih file
                gambar/foto QR Code yang dikirim oleh penonton.</p>
        </div>

        <!-- Tombol Aksi (Kamera & Upload Gambar) -->
        <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
            <button type="button" id="open-scanner-btn"
                class="rounded-xl bg-cyan-600 hover:bg-cyan-500 px-5 py-3 text-sm font-semibold text-white transition shadow-lg shadow-cyan-600/25">
                <i class="fa-solid fa-camera mr-2"></i> Buka Kamera Scanner
            </button>

            <!-- Tombol Pilih Gambar dari Galeri -->
            <label for="qr-image-input"
                class="cursor-pointer rounded-xl bg-blue-600/30 hover:bg-blue-600/40 border border-blue-500/40 px-5 py-3 text-sm font-semibold text-blue-300 transition">
                <i class="fa-solid fa-image mr-2"></i> Unggah Gambar QR
            </label>
            <input type="file" id="qr-image-input" accept="image/*" class="hidden">
        </div>

        <!-- Area Container Kamera -->
        <div id="scanner-container"
            class="hidden mt-4 max-w-md mx-auto rounded-xl border border-blue-800/80 bg-navy-950 p-4">
            <div id="reader" class="w-full"></div>
            <button type="button" id="close-scanner-btn" class="mt-3 text-xs text-rose-400 hover:underline">Tutup
                Kamera</button>
        </div>
    </div>

    <!-- GRID BAWAH: RINGKASAN KUOTA & RIWAYAT -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Kolom Kiri: Sisa Kuota -->
        <div class="rounded-2xl border border-blue-800/60 bg-navy-900/90 p-6">
            <h2 class="text-base font-bold text-white mb-4">Sisa Kuota Konser</h2>
            <div class="space-y-3">
                @forelse ($categories as $category)
                    <div class="flex items-center justify-between p-3 rounded-xl border border-blue-900/50 bg-navy-950/60">
                        <div>
                            <p class="text-xs font-bold text-white">{{ $category->concert?->title }}</p>
                            <span class="text-[11px] text-cyan-300 font-semibold">{{ $category->name }}</span>
                        </div>
                        <div class="text-right">
                            <span class="text-xs font-bold text-emerald-300">{{ $category->available_quota }}</span>
                            <span class="text-[10px] text-slate-400 block">tersisa</span>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 text-center py-4">Belum ada data kuota.</p>
                @endforelse
            </div>
        </div>

        <!-- Kolom Kanan: Riwayat Aktivitas Scan -->
        <div class="lg:col-span-2 rounded-2xl border border-blue-800/60 bg-navy-900/90 p-6">
            <h2 class="text-base font-bold text-white mb-4">Riwayat Aktivitas Scan</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-blue-900/70 text-xs uppercase text-slate-400">
                        <tr>
                            <th class="py-3 pr-4">Pengunjung / Kode</th>
                            <th class="py-3 px-4">Waktu Scan</th>
                            <th class="py-3 px-4">Kategori Tiket</th>
                            <th class="py-3 pl-4 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-blue-900/40">
                        @forelse ($scanLogs as $log)
                            <tr>
                                <td class="py-3 pr-4">
                                    <p class="font-medium text-white text-xs">
                                        {{ $log->booking?->user?->name ?? 'Tamu / Unknown' }}</p>
                                    <span class="text-[10px] text-cyan-300 font-mono">{{ $log->ticket_code }}</span>
                                </td>
                                <td class="py-3 px-4 text-xs text-slate-400">
                                    {{ $log->created_at->format('d M Y, H:i:s') }}
                                </td>
                                <td class="py-3 px-4">
                                    <!-- Menampilkan Kategori Tiket dengan Badge Keren -->
                                    @php
                                        $categoryName = $log->booking?->ticketCategory?->name ?? $log->message ?? 'Reguler';
                                        $badgeColor = match (strtolower($categoryName)) {
                                            'vvip' => 'bg-purple-500/10 text-purple-400 border-purple-500/20',
                                            'vip' => 'bg-amber-500/10 text-amber-400 border-amber-500/20',
                                            default => 'bg-cyan-500/10 text-cyan-400 border-cyan-500/20',
                                        };
                                    @endphp
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-semibold border {{ $badgeColor }}">
                                        {{ $categoryName }}
                                    </span>
                                </td>
                                <td class="py-3 pl-4 text-center">
                                    @if($log->status === 'Berhasil')
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                            Berhasil Masuk
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-rose-500/10 text-rose-400 border border-rose-500/20">
                                            {{ $log->status }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-slate-400 text-xs">Belum ada aktivitas scan yang
                                    tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- LOAD LIBRARY HTML5-QRCODE CDN -->
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <script>
        let html5QrCode = null;

        // Fungsi Helper untuk Kirim Data Scan ke Backend Laravel
        function sendScannedDataToBackend(decodedText) {
            fetch("{{ route('petugas.scan.ticket') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ qr_data: decodedText })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Gunakan setTimeout agar alert selesai ditutup user, baru halaman di-reload
                        alert("Berhasil: " + data.message);
                        location.reload();
                    } else {
                        alert("Gagal: " + data.message);
                    }
                })
                .catch(error => {
                    console.error("Error:", error);
                    alert("Terjadi kesalahan saat menghubungi server.");
                });
        }

        // 1. Logika Buka Kamera Langsung
        document.getElementById('open-scanner-btn').addEventListener('click', function () {
            const container = document.getElementById('scanner-container');
            container.classList.remove('hidden');
            this.classList.add('hidden');

            html5QrCode = new Html5Qrcode("reader");
            html5QrCode.start(
                { facingMode: "environment" },
                {
                    fps: 10,
                    qrbox: { width: 250, height: 250 }
                },
                (decodedText, decodedResult) => {
                    stopScanner();
                    sendScannedDataToBackend(decodedText);
                },
                (errorMessage) => { }
            ).catch((err) => {
                alert("Gagal mengakses kamera. Pastikan izin kamera diaktifkan.");
                stopScanner();
            });
        });

        document.getElementById('close-scanner-btn').addEventListener('click', function () {
            stopScanner();
        });

        function stopScanner() {
            if (html5QrCode && html5QrCode.isScanning) {
                html5QrCode.stop().then(() => {
                    document.getElementById('scanner-container').classList.add('hidden');
                    document.getElementById('open-scanner-btn').classList.remove('hidden');
                }).catch(err => {
                    console.log("Gagal menghentikan scanner.", err);
                });
            } else {
                document.getElementById('scanner-container').classList.add('hidden');
                document.getElementById('open-scanner-btn').classList.remove('hidden');
            }
        }

        // 2. Logika Scan Berupa File Gambar (Upload Gambar)
        document.getElementById('qr-image-input').addEventListener('change', e => {
            if (e.target.files.length === 0) {
                return;
            }

            const imageFile = e.target.files[0];
            const html5QrCodeForFile = new Html5Qrcode("reader");

            html5QrCodeForFile.scanFile(imageFile, true)
                .then(decodedText => {
                    sendScannedDataToBackend(decodedText);
                })
                .catch(err => {
                    alert("Gagal membaca QR Code dari gambar. Pastikan gambar jelas dan mengandung QR Code yang valid.");
                });
        });
    </script>
@endsection