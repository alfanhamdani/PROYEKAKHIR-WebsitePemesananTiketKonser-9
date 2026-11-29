<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Concert;
use App\Models\TicketCategory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function admin(): View
    {
        $totalConcerts = Concert::count();
        $totalUsers = User::count();
        $totalBookings = class_exists(Booking::class) ? Booking::count() : 0;
        $recentConcerts = Concert::with('ticketCategories')->latest()->take(6)->get();

        $serviceFee = (int) Cache::get('concertify.service_fee', 5000);
        $serviceFeeType = (string) Cache::get('concertify.service_fee_type', 'flat');

        return view('dashboards.admin', compact(
            'totalConcerts',
            'totalUsers',
            'totalBookings',
            'recentConcerts',
            'serviceFee',
            'serviceFeeType'
        ));
    }

    public function updateServiceFee(Request $request)
    {
        $validated = $request->validate([
            'service_fee_type' => ['required', 'in:flat,percent'],
            'service_fee' => [
                'required',
                'integer',
                'min:0',
                $request->input('service_fee_type') === 'percent' ? 'max:100' : 'max:10000000',
            ],
        ]);

        Cache::forever('concertify.service_fee_type', $validated['service_fee_type']);
        Cache::forever('concertify.service_fee', (int) $validated['service_fee']);

        return back()->with('success', 'Biaya layanan berhasil diperbarui!');
    }

    public function petugas(Request $request): View
    {
        $user = auth()->user();

        $concertIds = method_exists($user, 'concertsAsPetugas')
            ? $user->concertsAsPetugas()->pluck('concerts.id')
            : collect();

        $categories = class_exists(\App\Models\TicketCategory::class)
            ? \App\Models\TicketCategory::with('concert')->whereIn('concert_id', $concertIds)->latest()->get()
            : collect();

        // Ambil riwayat log scan terbaru
        $scanLogs = \App\Models\ScanLog::with(['booking.user', 'concert'])
            ->whereIn('concert_id', $concertIds)
            ->latest()
            ->take(15)
            ->get();

        return view('dashboards.petugas', compact('categories', 'scanLogs'));
    }

    public function event(): View
    {
        // Ambil konser yang HANYA dibuat oleh user/EO yang sedang login
        $concerts = Concert::with('ticketCategories')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('dashboards.event', compact('concerts'));
    }

    public function user(): View
    {
        $concerts = Concert::with('ticketCategories')
            ->where('is_published', true)
            ->latest()
            ->get();

        $bookings = class_exists(Booking::class)
            ? auth()->user()->bookings()->with(['concert', 'ticketCategory'])->latest()->get()
            : collect();

        return view('dashboards.user', compact('concerts', 'bookings'));
    }

    public function updateUserRole(Request $request, User $user)
    {
        $validated = $request->validate([
            'role' => ['required', 'in:admin,event,petugas,user'],
        ]);

        $user->update([
            'role' => $validated['role'],
        ]);

        return back()->with('success', 'Role pengguna berhasil diperbarui!');
    }

    public function destroyUser(User $user)
    {
        // Opsional: cegah admin menghapus akunnya sendiri
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();

        return back()->with('success', 'Pengguna berhasil dihapus dari sistem.');
    }

    public function processScan(Request $request)
    {
        $request->validate([
            'qr_data' => ['required', 'string'],
        ]);

        $qrRaw = $request->qr_data;
        $ticketCode = null;

        $jsonDecoded = json_decode($qrRaw, true);
        if ($jsonDecoded) {
            $ticketCode = $jsonDecoded['code'] ?? null;
        } else {
            $ticketCode = $qrRaw;
        }

        $petugas = auth()->user();

        // Cari data booking berdasarkan ticket_code
        $booking = \App\Models\Booking::where('ticket_code', $ticketCode)->first();

        // 1. Jika tiket tidak ditemukan di database
        if (!$booking) {
            \App\Models\ScanLog::create([
                'user_id' => $petugas->id,
                'concert_id' => 1,
                'ticket_code' => $ticketCode ?? 'UNKNOWN',
                'status' => 'Gagal',
                'message' => 'Tiket tidak ditemukan di database.'
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Tiket dengan kode tersebut tidak ditemukan di database!'
            ], 404);
        }

        // 2. CEK UTAMA: APAKAH TIKET SUDAH PERNAH DIGUNAKAN SEBELUMNYA?
        if (!empty($booking->checked_in_at)) {
            // Catat ke riwayat scan bahwa tiket ini ditolak karena sudah dipakai
            \App\Models\ScanLog::create([
                'user_id' => $petugas->id,
                'concert_id' => $booking->concert_id,
                'booking_id' => $booking->id,
                'ticket_code' => $ticketCode,
                'status' => 'Ditolak (Sudah Digunakan)',
                'message' => $booking->ticketCategory?->name ?? 'Reguler'
            ]);

            return response()->json([
                'success' => false,
                'message' => 'TIKET INVALID! Tiket ini sudah pernah digunakan pada ' . $booking->checked_in_at . '.'
            ], 400);
        }

        // 3. Cek otorisasi petugas terhadap konser
        $concertIds = method_exists($petugas, 'concertsAsPetugas')
            ? $petugas->concertsAsPetugas()->pluck('concerts.id')
            : collect();

        if (!$concertIds->contains($booking->concert_id)) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal: Petugas tidak ditugaskan untuk konser ini!'
            ], 403);
        }

        // 4. JIKA LOLOS: TANDAI TIKET SUDAH CHECK-IN SECARA EKSPLISIT
        $booking->checked_in_at = now();
        $booking->save(); // Menggunakan save() langsung untuk memastikan data masuk ke database

        // Catat log sukses ke riwayat scan
        $categoryName = $booking->ticketCategory?->name ?? 'Reguler';
        \App\Models\ScanLog::create([
            'user_id' => $petugas->id,
            'concert_id' => $booking->concert_id,
            'booking_id' => $booking->id,
            'ticket_code' => $ticketCode,
            'status' => 'Berhasil',
            'message' => $categoryName
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Tiket atas nama ' . ($booking->user?->name ?? 'Pengunjung') . ' berhasil divalidasi!',
            'booking' => $booking
        ]);
    }

    public function index()
    {
        // Mengambil konser milik EO beserta data bookings yang berstatus 'paid'
        $concerts = \App\Models\Concert::with([
            'bookings' => function ($query) {
                $query->where('status', 'paid');
            }
        ])->latest()->get();

        return view('dashboards.eo', compact('concerts'));
    }
}