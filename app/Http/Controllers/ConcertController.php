<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreConcertRequest;
use App\Http\Requests\UpdateConcertRequest;
use App\Models\Concert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
            ->when($request->boolean('hanya_published'), fn ($q) => $q->published())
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

        DB::transaction(function () use ($validated, $request) {
            $concert = new Concert([
                'title' => $validated['title'],
                'artist' => $validated['artist'],
                'venue' => $validated['venue'],
                'event_date' => $validated['event_date'],
                'description' => $validated['description'] ?? null,
                'is_published' => $validated['is_published'] ?? false,
            ]);
            $concert->user_id = $request->user()?->id;
            $concert->save();

            foreach (['Reguler', 'VIP', 'VVIP'] as $tierName) {
                $tierInput = $validated['tiers'][$tierName];
                $concert->ticketCategories()->create([
                    'name' => $tierName,
                    'price' => $tierInput['price'],
                    'total_quota' => $tierInput['total_quota'],
                    'available_quota' => $tierInput['total_quota'],
                ]);
            }
        });

        return redirect()
            ->route('concerts.index')
            ->with('success', 'Data konser dan kategori tiket (Reguler, VIP, VVIP) berhasil ditambahkan.');
    }

    public function show(Concert $concert)
    {
        $concert->load(['ticketCategories', 'bookings']);

        return view('concerts.show', compact('concert'));
    }

    public function edit(Concert $concert)
    {
        $concert->load('ticketCategories');

        return view('concerts.edit', compact('concert'));
    }

    public function update(UpdateConcertRequest $request, Concert $concert)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $concert) {
            $concert->update([
                'title' => $validated['title'],
                'artist' => $validated['artist'],
                'venue' => $validated['venue'],
                'event_date' => $validated['event_date'],
                'description' => $validated['description'] ?? null,
                'is_published' => $validated['is_published'] ?? false,
            ]);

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
        });

        return redirect()
            ->route('concerts.index')
            ->with('success', 'Data konser dan kuota tiket berhasil diperbarui.');
    }

    public function destroy(Concert $concert)
    {
        $concert->delete();

        return redirect()
            ->route('concerts.index')
            ->with('success', 'Data konser berhasil dihapus.');
    }
}