<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreConcertRequest;
use App\Http\Requests\UpdateConcertRequest;
use App\Models\Concert;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ConcertController extends Controller
{
    public function index(Request $request)
    {
        $concerts = Concert::with('ticketCategories')
            ->withCount('bookings')
            ->when($request->filled('cari'), function ($query) use ($request) {
                $cari = $request->cari;
                $query->where(function ($q) use ($cari) {
                    $q->where('title', 'like', "%{$cari}%")
                        ->orWhere('artist', 'like', "%{$cari}%")
                        ->orWhere('venue', 'like', "%{$cari}%");
                });
            })
            ->when($request->boolean('hanya_published'), fn($q) => $q->published())
            ->latest('event_date')
            ->paginate(10)
            ->withQueryString();

        return view('concerts.index', compact('concerts'));
    }

    public function create()
    {
        $concert = new Concert();

        return view('concerts.create', compact('concert'));
    }

    public function store(StoreConcertRequest $request)
    {
        $validated = $request->validated();

        // Validasi tambahan khusus untuk memastikan email petugas belum terdaftar di database
        if ($request->filled('petugas')) {
            foreach ($request->petugas as $pData) {
                if (!empty($pData['email'])) {
                    $existingUser = \App\Models\User::where('email', $pData['email'])->exists();
                    if ($existingUser) {
                        return back()
                            ->withInput()
                            ->withErrors(['petugas.*.email' => 'Salah satu email petugas sudah terdaftar di dalam sistem, silakan gunakan email lain.']);
                    }
                }
            }
        }

        DB::transaction(function () use ($validated, $request) {
            // 1. Tangani Upload File Foto Konser ke folder public/images/concerts dengan nama asli
            $imageName = null;
            if ($request->hasFile('photo')) {
                $file = $request->file('photo');
                $imageName = $file->getClientOriginalName();
                $file->move(public_path('images/concerts'), $imageName);
            }

            // 2. Simpan Konser
            $concert = new Concert([
                'title' => $validated['title'],
                'artist' => $validated['artist'],
                'venue' => $validated['venue'],
                'event_date' => $validated['event_date'],
                'description' => $validated['description'] ?? null,
                'is_published' => $validated['is_published'] ?? false,
                'image' => $imageName ?? ($validated['image'] ?? null),
            ]);
            $concert->user_id = $request->user()?->id;
            $concert->save();

            // 3. Simpan Kategori Tiket
            foreach (['Reguler', 'VIP', 'VVIP'] as $tierName) {
                $tierInput = $validated['tiers'][$tierName];
                $concert->ticketCategories()->create([
                    'name' => $tierName,
                    'price' => $tierInput['price'],
                    'total_quota' => $tierInput['total_quota'],
                    'available_quota' => $tierInput['total_quota'],
                ]);
            }

            // 4. Simpan Banyak Petugas (Looping dari form array)
            if ($request->filled('petugas')) {
                foreach ($request->petugas as $pData) {
                    if (!empty($pData['name']) && !empty($pData['email']) && !empty($pData['password'])) {
                        $petugas = User::create([
                            'name' => $pData['name'],
                            'email' => $pData['email'],
                            'password' => Hash::make($pData['password']),
                            'role' => 'petugas',
                        ]);

                        // Hubungkan ke konser melalui tabel pivot concert_petugas
                        $concert->petugas()->attach($petugas->id);
                    }
                }
            }
        });

        return redirect()
            ->to('/event/dashboard')
            ->with('success', 'Data konser, kategori tiket, foto, dan daftar petugas lapangan berhasil ditambahkan.');
    }

    public function show(Concert $concert)
    {
        $concert->load(['ticketCategories', 'bookings', 'petugas']);

        return view('concerts.show', compact('concert'));
    }

    public function edit(Concert $concert)
    {
        // Muat relasi kategori tiket dan petugas yang bertugas
        $concert->load(['ticketCategories', 'petugas']);

        return view('concerts.edit', compact('concert'));
    }

    public function update(Request $request, Concert $concert)
    {
        $userRole = strtolower((string) auth()->user()?->role);

        // 1. JIKA YANG MENGEDIT ADALAH ADMIN
        if ($userRole === 'admin') {
            $concert->update([
                'is_published' => $request->has('is_published') ? 1 : 0,
            ]);

            return redirect()
                ->to('/admin/dashboard')
                ->with('success', 'Status publikasi konser berhasil diperbarui oleh Admin.');
        }

        // 2. JIKA YANG MENGEDIT ADALAH EVENT ORGANIZER (EO)
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'artist' => 'required|string|max:255',
            'venue' => 'required|string|max:255',
            'event_date' => 'required|date',
            'description' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'is_published' => 'nullable',
            'tiers' => 'required|array',
            'tiers.*.price' => 'required|numeric|min:0',
            'tiers.*.total_quota' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($validated, $request, $concert) {
            // Tangani Upload Foto Baru ke Supabase Storage Jika Ada
            $imagePath = $concert->image; // Pertahankan path/foto lama secara default

            if ($request->hasFile('photo')) {
                // Hapus foto lama di Supabase jika ada
                if ($concert->image) {
                    Storage::disk('supabase')->delete($concert->image);
                }

                // Upload foto baru langsung ke Supabase Storage (disimpan di folder 'concerts')
                $imagePath = $request->file('photo')->store('concerts', 'supabase');
            }

            // 1. Perbarui Data Konser Utama
            $concert->update([
                'title' => $validated['title'],
                'artist' => $validated['artist'],
                'venue' => $validated['venue'],
                'event_date' => $validated['event_date'],
                'description' => $validated['description'] ?? null,
                'image' => $imagePath, // Simpan path dari Supabase (baru atau lama)
                'is_published' => $request->has('is_published') ? 1 : 0,
            ]);

            // 2. Perbarui Kategori Tiket
            $concert->load('ticketCategories');

            foreach (['Reguler', 'VIP', 'VVIP'] as $tierName) {
                $tierInput = $validated['tiers'][$tierName];
                $existingTier = $concert->ticketCategories->firstWhere('name', $tierName);

                if ($existingTier) {
                    $soldCount = max(0, $existingTier->total_quota - $existingTier->available_quota);
                    $newTotal = (int) $tierInput['total_quota'];
                    $newAvailable = max(0, $newTotal - $soldCount);

                    $existingTier->update([
                        'price' => $tierInput['price'],
                        'total_quota' => $newTotal,
                        'available_quota' => $newAvailable,
                    ]);
                } else {
                    $concert->ticketCategories()->create([
                        'name' => $tierName,
                        'price' => $tierInput['price'],
                        'total_quota' => $tierInput['total_quota'],
                        'available_quota' => $tierInput['total_quota'],
                    ]);
                }
            }

            // 3. Tambahkan Petugas Baru (Dengan validasi email unik di database)
            if ($request->filled('new_petugas.email') && !empty($request->new_petugas['name'])) {
                $request->validate([
                    'new_petugas.name' => ['required', 'string', 'max:100'],
                    'new_petugas.email' => ['required', 'email', 'max:150', 'unique:users,email'],
                    'new_petugas.password' => ['required', 'string', 'min:8'],
                ], [
                    'new_petugas.email.unique' => 'Email petugas ini sudah terdaftar di dalam sistem, silakan gunakan email lain.',
                ]);

                $petugas = User::create([
                    'name' => $request->new_petugas['name'],
                    'email' => $request->new_petugas['email'],
                    'password' => Hash::make($request->new_petugas['password']),
                    'role' => 'petugas',
                ]);

                // Hubungkan ke konser via tabel pivot concert_petugas
                $concert->petugas()->attach($petugas->id);
            }
        });

        return redirect()
            ->to('/event/dashboard')
            ->with('success', 'Data konser, kuota tiket, foto, dan petugas lapangan berhasil diperbarui.');
    }

    public function destroy(Concert $concert)
    {
        $userRole = strtolower((string) auth()->user()?->role);

        $concert->delete();

        // Tentukan URL redirect berdasarkan role yang sedang login
        $redirectUrl = match ($userRole) {
            'admin' => '/admin/dashboard',
            'event' => '/event/dashboard',
            default => route('concerts.index'),
        };

        return redirect()
            ->to($redirectUrl)
            ->with('success', 'Konser beserta data terkait berhasil dihapus.');
    }

    // Method untuk menyimpan petugas baru melalui halaman lain (jika dibutuhkan terpisah)
    public function storePetugas(Request $request, Concert $concert)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $petugas = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'petugas',
        ]);

        $concert->petugas()->attach($petugas->id);

        return back()->with('success', 'Petugas lapangan berhasil ditambahkan dan ditugaskan ke konser ini!');
    }

    // Method untuk menghapus penugasan petugas dari konser ini (Detach dari tabel pivot)
    public function destroyPetugas(Concert $concert, User $petugas)
    {
        $concert->petugas()->detach($petugas->id);

        return back()->with('success', 'Penugasan petugas berhasil dihapus dari konser ini.');
    }
}