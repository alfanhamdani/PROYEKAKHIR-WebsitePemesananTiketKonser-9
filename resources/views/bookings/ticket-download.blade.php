<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Ticket Concertify — {{ $ticketCode }}</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', Arial, sans-serif; }
        body {
            margin: 0;
            padding: 28px;
            background: #0b1730;
            color: #f8fafc;
            display: flex;
            justify-content: center;
        }
        .ticket-card {
            width: 100%;
            max-width: 540px;
            background: #102347;
            border: 1px solid #2563eb;
            border-radius: 20px;
            padding: 28px;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.45);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px dashed #3b82f6;
            padding-bottom: 16px;
            margin-bottom: 20px;
        }
        .brand { font-size: 20px; font-weight: 800; letter-spacing: 1px; color: #60a5fa; }
        .badge {
            background: rgba(59, 130, 246, 0.2);
            color: #93c5fd;
            border: 1px solid #3b82f6;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }
        .concert-title { font-size: 22px; font-weight: 800; margin: 0 0 6px; }
        .meta { font-size: 13px; color: #cbd5e1; margin-bottom: 18px; line-height: 1.6; }
        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            background: #060d1d;
            border-radius: 14px;
            padding: 16px;
            margin-bottom: 22px;
        }
        .label { font-size: 11px; color: #94a3b8; text-transform: uppercase; }
        .val { font-size: 14px; font-weight: 700; color: #ffffff; margin-top: 3px; }
        .qr-box {
            background: #ffffff;
            color: #060d1d;
            border-radius: 16px;
            padding: 20px;
            text-align: center;
            margin-bottom: 18px;
        }
        #qrcode {
            display: flex;
            justify-content: center;
            margin-bottom: 12px;
        }
        .code-text {
            font-size: 16px;
            font-weight: 800;
            letter-spacing: 2px;
            color: #0b1730;
        }
        .note {
            background: rgba(16, 185, 129, 0.12);
            border: 1px solid rgba(16, 185, 129, 0.4);
            color: #a7f3d0;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 12px;
            line-height: 1.5;
        }
        .actions {
            margin-top: 18px;
            display: flex;
            gap: 10px;
        }
        button {
            flex: 1;
            padding: 11px 14px;
            border-radius: 10px;
            border: none;
            background: #2563eb;
            color: #fff;
            font-weight: 700;
            cursor: pointer;
        }
        @media print {
            body { background: #fff; padding: 0; }
            .actions { display: none; }
        }
    </style>
</head>
<body>
    <div class="ticket-card">
        <div class="header">
            <div class="brand">CONCERTIFY</div>
            <div class="badge">E-TICKET VALID</div>
        </div>

        <h1 class="concert-title">{{ $booking->concert->title ?? 'Konser Concertify' }}</h1>
        <div class="meta">
            Artis: <strong>{{ $booking->concert->artist ?? '-' }}</strong><br>
            Lokasi: <strong>{{ $booking->concert->venue ?? '-' }}</strong><br>
            Tanggal: <strong>{{ $booking->concert->event_date ?? '-' }}</strong>
        </div>

        <div class="grid">
            <div>
                <div class="label">Nama Pemesan</div>
                <div class="val">{{ $booking->user->name ?? auth()->user()->name }}</div>
            </div>
            <div>
                <div class="label">Kategori Tiket</div>
                <div class="val">{{ $booking->ticketCategory->name ?? 'Reguler' }}</div>
            </div>
            <div>
                <div class="label">Jumlah Tiket</div>
                <div class="val">{{ $booking->quantity ?? 1 }} Tiket</div>
            </div>
            <div>
                <div class="label">Status Pesanan</div>
                <div class="val">{{ strtoupper($booking->status ?? 'CONFIRMED') }}</div>
            </div>
        </div>

        <div class="qr-box">
            <div id="qrcode"></div>
            <div class="code-text">{{ $ticketCode }}</div>
        </div>

        <div class="note">
            <strong>Info Penukaran Gelang Hari H:</strong> Tunjukkan QR Code dan kode tiket ini beserta identitas diri di loket penukaran gelang (<em>wristband exchange</em>) saat hari H konser.
        </div>

        <div class="actions">
            <button type="button" onclick="window.print()">Cetak / Simpan PDF</button>
        </div>
    </div>

    <script>
        (function () {
            const payload = JSON.stringify({
                code: "{{ $ticketCode }}",
                concert: @json($booking->concert->title ?? ''),
                category: @json($booking->ticketCategory->name ?? ''),
                qty: {{ (int) ($booking->quantity ?? 1) }}
            });

            if (typeof QRCode !== 'undefined') {
                new QRCode(document.getElementById('qrcode'), {
                    text: payload,
                    width: 170,
                    height: 170,
                    colorDark: '#060d1d',
                    colorLight: '#ffffff',
                    correctLevel: QRCode.CorrectLevel.H
                });
            }
        })();
    </script>
</body>
</html>