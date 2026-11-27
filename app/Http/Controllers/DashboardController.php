<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Concert;
use App\Models\TicketCategory;
use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function admin(): View
    {
        $totalConcerts = Concert::count();
        $totalUsers = User::count();
        $totalBookings = class_exists(Booking::class) ? Booking::count() : 0;
        $recentConcerts = Concert::with('ticketCategories')->latest()->take(6)->get();

        return view('dashboards.admin', compact(
            'totalConcerts',
            'totalUsers',
            'totalBookings',
            'recentConcerts'
        ));
    }

    public function petugas(): View
    {
        $user = auth()->user();

        // Ambil ID konser yang ditugaskan khusus ke petugas ini melalui relasi pivot
        $concertIds = method_exists($user, 'concertsAsPetugas')
            ? $user->concertsAsPetugas()->pluck('concerts.id')
            : collect();

        // Filter kategori tiket hanya untuk konser yang ditugaskan ke petugas ini
        $categories = class_exists(TicketCategory::class)
            ? TicketCategory::with('concert')->whereIn('concert_id', $concertIds)->latest()->get()
            : collect();

        // Filter pesanan tiket hanya untuk konser yang ditugaskan ke petugas ini
        $bookings = class_exists(Booking::class)
            ? Booking::with(['user', 'concert', 'ticketCategory'])->whereIn('concert_id', $concertIds)->latest()->take(15)->get()
            : collect();

        return view('dashboards.petugas', compact('categories', 'bookings'));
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
}