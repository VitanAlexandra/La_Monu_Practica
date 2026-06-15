<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\EventType;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $q = trim($request->get('q', ''));

        $reservations = Reservation::with('eventType')
            ->when($q, function($query) use ($q) {
                $query->where(function($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('phone', 'like', "%{$q}%")
                        ->orWhereHas('eventType', function($ev) use ($q) {
                            $ev->where('name', 'like', "%{$q}%");
                        });
                });
            })
            ->latest()
            ->paginate(15)
            ->appends($request->only('q'));

        return view('admin.reservations.index', compact('reservations'));
    }

    /**
     * Update only status via AJAX
     */
    public function statusUpdate(Request $request, Reservation $reservation)
    {
        $allowed = ['nouă','new','confirmată','confirmed','în așteptare','pending','finalizată','finalizata','anulată','anulata','respinsă','respinsa','contactat','contactată','contactata'];
        $status = $request->get('status');

        if(!in_array($status, $allowed)){
            return response()->json(['success' => false, 'message' => 'Status invalid'], 422);
        }

        // Normalize a few common english keys to Romanian display keys
        $map = [
            'new' => 'nouă', 'confirmed' => 'confirmată', 'pending' => 'în așteptare', 'finalized' => 'finalizată',
            'finalizata' => 'finalizată', 'anulata' => 'anulată', 'respinsa' => 'respinsă',
            'contacted' => 'contactat'
        ];

        $normalized = $map[$status] ?? $status;

        $reservation->status = $normalized;
        $reservation->save();

        return response()->json(['success' => true, 'status' => $normalized]);
    }

    public function show(Reservation $reservation)
    {
        $reservation->load('eventType');
        return view('admin.reservations.show', ['reservation' => $reservation]);
    }

    public function edit(Reservation $reservation)
    {
        $reservation->load('eventType');
        $eventTypes = EventType::orderBy('name')->get();
        return view('admin.reservations.edit', compact('reservation', 'eventTypes'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|nullable|email|max:255',
            'phone' => 'sometimes|nullable|string|max:50',
            'event_type_id' => 'sometimes|nullable|exists:event_types,id',
            'guests' => 'sometimes|nullable|integer|min:0',
            'date' => 'sometimes|nullable|date',
            'message' => 'sometimes|nullable|string',
            'status' => 'sometimes|required|in:nouă,confirmată,în așteptare,finalizată,anulată,respinsă,contactat,new,confirmed,pending,finalizata,anulata,respinsa,contacted',
        ]);

        $reservation->update($validated);
        return redirect()->route('admin.reservations.index')->with('success', 'Rezervarea a fost actualizată cu succes!');
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();
        return redirect()->route('admin.reservations.index')->with('success', 'Rezervare ștearsă cu succes!');
    }
}
