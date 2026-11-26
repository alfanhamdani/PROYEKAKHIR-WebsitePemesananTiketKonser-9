<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Concert;
use App\Models\TicketCategory;
use App\Models\User;
use Illuminate\View\View;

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
        $categories = class_exists(TicketCategory::class)
            ? TicketCategory::with('concert')->latest()->get()
            : collect();

        $bookings = class_exists(Booking::class)
            ? Booking::with(['user', 'concert', 'ticketCategory'])->latest()->take(15)->get()
            : collect();

        return view('dashboards.petugas', compact('categories', 'bookings'));
    }

    public function event(): View
    {
        // Ambil konser yang HANYA dibuat oleh user/EO yang sedang login
        $concerts = Concert::with('ticketCategories')
            ->where('user_id', auth()->id()) // <--- Tambahkan filter ini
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

        // Ganti dari $myBookings menjadi $bookings
        $bookings = class_exists(Booking::class)
            ? auth()->user()->bookings()->with(['concert', 'ticketCategory'])->latest()->get()
            : collect();

        return view('dashboards.user', compact('concerts', 'bookings'));
    }
}