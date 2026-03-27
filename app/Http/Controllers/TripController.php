<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TripController extends Controller
{
    /** Dashboard — trips list + analytics data */
    public function index()
    {
        $user = Auth::user();
        $trips = $user->trips()->latest()->get();

        // ── Analytics: trips per day (last 7 days) ────────────────
        $last7 = collect(range(6, 0))->map(function ($daysAgo) use ($user) {
            $date = now()->subDays($daysAgo)->toDateString();
            return [
            'date' => now()->subDays($daysAgo)->format('D'),
            'count' => $user->trips()
            ->whereDate('created_at', $date)
            ->count(),
            ];
        });

        // ── Analytics: status breakdown ───────────────────────────
        $statusBreakdown = [
            'active' => $trips->where('status', 'active')->count(),
            'completed' => $trips->where('status', 'completed')->count(),
            'standby' => $trips->where('status', 'standby')->count(),
            'cancelled' => $trips->where('status', 'cancelled')->count(),
        ];

        // ── Analytics: top drivers ────────────────────────────────
        $topDrivers = $user->trips()
            ->selectRaw('driver_name, count(*) as total')
            ->groupBy('driver_name')
            ->orderByDesc('total')
            ->limit(5)
            ->pluck('total', 'driver_name');

        return view('dashboard', compact('trips', 'last7', 'statusBreakdown', 'topDrivers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'driver_name' => 'required|string|max:255',
            'driver_phone' => 'nullable|string|max:20',
            'customer_name' => 'nullable|string|max:255',
        ]);

        Auth::user()->trips()->create([
            'driver_name' => $request->driver_name,
            'driver_phone' => $request->driver_phone,
            'customer_name' => $request->customer_name,
            'start_lat' => 0.0,
            'start_lng' => 0.0,
            'end_lat' => 0.0,
            'end_lng' => 0.0,
            'status' => 'standby',
            'started_at' => null,
        ]);

        return back()->with('success', 'Carrier added successfully!');
    }

    public function initialize(Trip $trip)
    {
        $trip->update([
            'status' => 'active',
            'started_at' => now(),
            'current_lat' => $trip->start_lat,
            'current_lng' => $trip->start_lng,
        ]);

        return back()->with('success', 'Session initialized!');
    }

    public function show(Trip $trip)
    {
        return view('trips.show', compact('trip'));
    }

    // ── Feature 2: Share Live Trip Link ──────────────────────────

    /** Generate a share token and return it */
    public function share(Trip $trip)
    {
        $this->authorizeTrip($trip);
        $token = $trip->share_token ?? $trip->generateShareToken();
        return response()->json(['token' => $token, 'url' => route('trip.public', $token)]);
    }

    /** Revoke the share token */
    public function revokeShare(Trip $trip)
    {
        $this->authorizeTrip($trip);
        $trip->revokeShareToken();
        return response()->json(['ok' => true]);
    }

    /** Public (no-auth) live view via share token */
    public function publicView(string $token)
    {
        $trip = Trip::where('share_token', $token)->firstOrFail();
        return view('trips.public', compact('trip'));
    }

    private function authorizeTrip(Trip $trip): void
    {
        if ($trip->user_id !== Auth::id())
            abort(403);
    }
}
