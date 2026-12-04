<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Concert;
use App\Models\TicketCategory;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $bookings = Booking::with(['concert', 'ticketCategory', 'user'])
            ->when($user && !in_array($user->role, ['admin', 'petugas']), function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('bookings.index', compact('bookings'));
    }

    public function store(StoreBookingRequest $request)
    {
        if (strtolower((string) auth()->user()?->role) !== 'user') {
            abort(403, 'Hanya akun pengguna (pembeli) yang dapat memesan tiket.');
        }

        $validated = $request->validated();

        $concert = Concert::find($validated['concert_id']);
        if (!$concert) {
            throw ValidationException::withMessages([
                'concert_id' => 'Konser yang dipilih tidak ditemukan.',
            ]);
        }

        if ($concert->event_date && now()->greaterThanOrEqualTo($concert->event_date)) {
            throw ValidationException::withMessages([
                'concert_id' => 'Pemesanan ditutup karena konser sudah melewati batas waktu.',
            ]);
        }

        $booking = DB::transaction(function () use ($validated, $request, $concert) {
            $category = TicketCategory::where('id', $validated['ticket_category_id'])
                ->where('concert_id', $concert->id)
                ->lockForUpdate()
                ->first();

            if (!$category) {
                throw ValidationException::withMessages([
                    'ticket_category_id' => 'Kategori tiket tidak sesuai dengan konser yang dipilih.',
                ]);
            }

            $qty = (int) $validated['quantity'];

            if ($category->available_quota < $qty) {
                throw ValidationException::withMessages([
                    'quantity' => "Sisa kuota kategori {$category->name} tidak mencukupi (tersisa {$category->available_quota} tiket).",
                ]);
            }

            $userId = $request->user()?->id
                ?? User::where('email', 'user@konser.com')->value('id')
                ?? User::query()->value('id');

            $method = $validated['payment_method'];
            $paymentCode = $this->generatePaymentCode($method);

            // Tentukan biaya layanan admin (Contoh: Rp 5.000 per tiket, masuk ke pendapatan Admin)
            $adminFeePerTicket = 5000;
            $totalAdminFee = $adminFeePerTicket * $qty;

            // Harga murni tiket untuk EO
            $ticketSubtotal = $category->price * $qty;

            // Total keseluruhan yang dibayar pembeli (Tiket + Biaya Layanan Admin)
            $grandTotal = $ticketSubtotal + $totalAdminFee;

            $category->decrement('available_quota', $qty);

            return Booking::create([
                'booking_code' => 'TKT-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
                'user_id' => $userId,
                'concert_id' => $category->concert_id,
                'ticket_category_id' => $category->id,
                'quantity' => $qty,
                'total_price' => $grandTotal,
                'admin_fee' => $totalAdminFee,
                'payment_method' => $method,
                'payment_code' => $paymentCode,
                'status' => 'pending',
                'expires_at' => now()->addMinutes(15),
            ]);
        });

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', 'Pesanan berhasil dibuat! Biaya layanan telah dialokasikan ke sistem admin.');
    }

    public function show(Request $request, Booking $booking)
    {
        $user = $request->user();
        if ($user && !in_array($user->role, ['admin', 'petugas']) && $booking->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }

        $booking->load(['concert', 'ticketCategory', 'user']);

        return view('bookings.show', compact('booking'));
    }

    public function pay(Request $request, Booking $booking)
    {
        $user = $request->user();
        if ($user && !in_array($user->role, ['admin', 'petugas']) && $booking->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses untuk membayar pesanan ini.');
        }

        if ($booking->status === 'paid') {
            return redirect()
                ->route('bookings.show', $booking)
                ->with('success', 'Pesanan ini sudah lunas.');
        }

        if ($booking->expires_at && now()->greaterThan($booking->expires_at)) {
            DB::transaction(function () use ($booking) {
                $locked = Booking::where('id', $booking->id)->lockForUpdate()->first();
                if ($locked && $locked->status === 'pending') {
                    $locked->update(['status' => 'expired']);
                    TicketCategory::where('id', $locked->ticket_category_id)
                        ->increment('available_quota', $locked->quantity);
                }
            });

            return redirect()
                ->route('bookings.show', $booking)
                ->withErrors(['payment' => 'Waktu pembayaran telah habis. Silakan buat pesanan baru.']);
        }

        $booking->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', 'Pembayaran berhasil dikonfirmasi! E-Ticket Anda sudah aktif.');
    }

    private function generatePaymentCode(string $method): string
    {
        return match ($method) {
            'VA_BCA' => '88010' . random_int(1000000000, 9999999999),
            'VA_MANDIRI' => '89020' . random_int(1000000000, 9999999999),
            'VA_BRI' => '88810' . random_int(1000000000, 9999999999),
            'EWALLET_GOPAY', 'EWALLET_DANA', 'EWALLET_OVO' => '08' . random_int(1100000000, 9999999999),
            default => 'QRIS-' . strtoupper(Str::random(10)),
        };
    }

    public function downloadTicket(Request $request, Booking $booking): Response
    {
        $user = $request->user();
        $isOwner = (int) $booking->user_id === (int) $user->id;
        $isStaff = in_array(strtolower((string) $user->role), ['admin', 'petugas'], true);

        if (!$isOwner && !$isStaff) {
            abort(403, 'Anda tidak memiliki hak akses ke E-Ticket ini.');
        }

        $booking->loadMissing(['concert', 'ticketCategory', 'user']);
        $ticketCode = $booking->getOrGenerateTicketCode();

        $html = view('bookings.ticket-download', compact('booking', 'ticketCode'))->render();

        return response($html, 200, [
            'Content-Type' => 'text/html; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="ETicket-' . $ticketCode . '.html"',
        ]);
    }

    public function payment(Request $request, Booking $booking): View
    {
        if ((int) $booking->user_id !== (int) $request->user()->id) {
            abort(403, 'Anda tidak memiliki hak akses ke pembayaran pesanan ini.');
        }

        $booking->loadMissing(['concert', 'ticketCategory', 'user']);
        $ticketCode = $booking->getOrGenerateTicketCode();
        $totalAmount = (int) (($booking->total_price ?? 0) ?: (($booking->ticketCategory->price ?? 0) * ($booking->quantity ?? 1)));

        // Payload QRIS statis/dinamis ringkas untuk dirender menjadi QR Code
        $qrisPayload = "QRIS|CONCERTIFY|{$ticketCode}|TOTAL:{$totalAmount}";

        return view('bookings.payment', compact('booking', 'ticketCode', 'totalAmount', 'qrisPayload'));
    }

    public function confirmPayment(Request $request, Booking $booking): RedirectResponse
    {
        if ((int) $booking->user_id !== (int) $request->user()->id) {
            abort(403, 'Anda tidak memiliki hak akses ke pembayaran pesanan ini.');
        }

        $booking->forceFill([
            'payment_method' => 'qris',
            'status' => 'paid',
        ])->save();

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', 'Pembayaran QRIS berhasil dikonfirmasi! E-Ticket siap diunduh.');
    }
}