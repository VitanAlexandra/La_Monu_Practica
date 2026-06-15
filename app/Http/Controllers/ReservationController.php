<?php

namespace App\Http\Controllers;

use App\Models\AvailabilityCalendar;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ReservationController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'event_type' => 'required|exists:event_types,id',
            'guests' => 'required|integer|min:1',
            'desired_date' => 'required|date',
            'message' => 'nullable|string|max:1000',
            'privacy' => 'accepted',
        ], [
            'name.required' => 'Numele este obligatoriu.',
            'phone.required' => 'Telefonul este obligatoriu.',
            'email.required' => 'Email-ul este obligatoriu.',
            'email.email' => 'Email-ul nu este valid.',
            'event_type.required' => 'Tipul de eveniment este obligatoriu.',
            'event_type.exists' => 'Tipul de eveniment selectat nu este valid.',
            'guests.required' => 'Numărul de invitați este obligatoriu.',
            'guests.integer' => 'Numărul de invitați trebuie să fie un număr întreg.',
            'guests.min' => 'Trebuie cel puțin 1 invitat.',
            'desired_date.required' => 'Data dorită este obligatorie.',
            'desired_date.date' => 'Data dorită trebuie să fie o dată validă.',
            'privacy.accepted' => 'Trebuie să accepți politica de confidențialitate.',
        ]);

        try {
            $reservation = Reservation::create([
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'email' => $validated['email'],
                'event_type_id' => $validated['event_type'],
                'guests' => $validated['guests'],
                'date' => $validated['desired_date'],
                'message' => $validated['message'] ?? null,
                'status' => 'nouă',
            ]);

            AvailabilityCalendar::firstOrCreate(
                ['date' => $reservation->date],
                ['status' => AvailabilityCalendar::STATUS_PENDING]
            )->update(['status' => AvailabilityCalendar::STATUS_PENDING]);

            return redirect()->route('site.reservations')->with('success', 'Rezervarea ta a fost trimisă cu succes. Vom reveni în curând.');
        } catch (\Throwable $exception) {
            Log::error('Reservation save failed: ' . $exception->getMessage(), [
                'request' => $request->all(),
            ]);

            return back()->withInput()->with('error', 'A apărut o eroare la salvarea rezervării. Te rugăm să încerci din nou.');
        }
    }
}
