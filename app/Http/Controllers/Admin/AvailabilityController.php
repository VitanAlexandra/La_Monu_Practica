<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AvailabilityCalendar;
use Illuminate\Http\Request;

class AvailabilityController extends Controller
{
    public function index()
    {
        // Month/year navigation using YYYY-MM format
        $selectedMonth = request('month', now()->format('Y-m'));
        [$year, $month] = explode('-', $selectedMonth);
        $year = (int) $year;
        $month = (int) $month;

        // Get all availability entries (exceptions)
        $availability = AvailabilityCalendar::orderBy('date')->get();

        // Compute statistics for the selected month
        $start = \Carbon\Carbon::create($year, $month, 1)->startOfMonth();
        $end = (clone $start)->endOfMonth();
        $totalDays = $start->daysInMonth;

        $unavailableCount = AvailabilityCalendar::whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->where('status', 'unavailable')
            ->count();

        $pendingCount = AvailabilityCalendar::whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->where('status', 'pending')
            ->count();

        // Days not present in DB are considered available
        $availableCount = $totalDays - $unavailableCount - $pendingCount;

        $monthsRo = [
            'ianuarie',
            'februarie',
            'martie',
            'aprilie',
            'mai',
            'iunie',
            'iulie',
            'august',
            'septembrie',
            'octombrie',
            'noiembrie',
            'decembrie',
        ];

        return view('admin.availability.index', compact('availability', 'month', 'year', 'monthsRo', 'availableCount', 'pendingCount', 'unavailableCount', 'totalDays'));
    }

    public function update(Request $request, AvailabilityCalendar $availability)
    {
        $validated = $request->validate([
            'status' => 'required|in:available,unavailable,pending',
        ]);

        $availability->update($validated);
        return back()->with('success', 'Status actualizat!');
    }

    // Returns JSON events for the calendar
    public function events()
    {
        $items = AvailabilityCalendar::all();
        $events = $items->map(function ($item) {
            // Romanian titles
            $titles = [
                'available' => 'Disponibilă',
                'pending' => 'În așteptare',
                'unavailable' => 'Indisponibilă',
            ];

            return [
                'id' => $item->id,
                'title' => $titles[$item->status] ?? $titles['available'],
                'start' => $item->date,
                'allDay' => true,
                'backgroundColor' => 'transparent',
                'borderColor' => 'transparent',
                'extendedProps' => [
                    'status' => $item->status,
                    'notes' => $item->notes,
                ],
            ];
        });

        return response()->json($events);
    }

    // Save or update a date status (upsert)
    public function save(Request $request)
    {
        \Log::info('AvailabilityController::save called', ['payload' => $request->all()]);

        $validated = $request->validate([
            'date' => 'required|date',
            'status' => 'required|in:available,unavailable,pending,disponibilă,disponibila,disponibil,în așteptare,in asteptare,indisponibilă,indisponibila',
            'notes' => 'nullable|string|max:2000',
        ]);

        $status = $this->normalizeStatus($validated['status']);
        $date = \Carbon\Carbon::parse($validated['date'])->toDateString();

        \Log::info('AvailabilityController::save validated', [
            'date' => $date,
            'status' => $status,
        ]);

        if ($status === AvailabilityCalendar::STATUS_AVAILABLE) {
            $deleted = AvailabilityCalendar::where('date', $date)->delete();
            \Log::info('Availability removed (set available)', ['date' => $date, 'deleted' => $deleted]);
            return response()->json(['success' => true, 'deleted' => (bool)$deleted, 'status' => $status, 'date' => $date]);
        }

        $record = AvailabilityCalendar::updateOrCreate([
            'date' => $date
        ], [
            'status' => $status,
            'notes' => $validated['notes'] ?? null,
        ]);

        \Log::info('Availability saved', ['date' => $date, 'status' => $status, 'id' => $record->id]);

        return response()->json(['success' => true, 'record' => $record->toArray(), 'status' => $status]);
    }

    // Alias for save - single date update via requested route name
    public function updateDate(Request $request)
    {
        return $this->save($request);
    }

    // Bulk update dates between start and end (inclusive) or by month/year
    public function updateMonth(Request $request)
    {
        \Log::info('AvailabilityController::updateMonth called', ['payload' => $request->all()]);

        $validated = $request->validate([
            'status' => 'required|in:available,unavailable,pending,disponibilă,disponibila,disponibil,în așteptare,in asteptare,indisponibilă,indisponibila',
            'start' => 'required|date',
            'end' => 'required|date',
        ]);

        $status = $this->normalizeStatus($validated['status']);
        $start = \Carbon\Carbon::parse($validated['start']);
        $end = \Carbon\Carbon::parse($validated['end']);

        $dates = [];
        for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
            $dates[] = $d->toDateString();
        }

        foreach ($dates as $dt) {
            if ($status === AvailabilityCalendar::STATUS_AVAILABLE) {
                AvailabilityCalendar::where('date', $dt)->delete();
            } else {
                AvailabilityCalendar::updateOrCreate([
                    'date' => $dt
                ], [
                    'status' => $status,
                ]);
            }
        }

        \Log::info('AvailabilityController::updateMonth completed', ['start' => $start->toDateString(), 'end' => $end->toDateString(), 'status' => $status, 'count' => count($dates)]);

        return response()->json(['success' => true, 'updated' => count($dates), 'status' => $status]);
    }

    private function normalizeStatus(string $status): string
    {
        $status = trim(strtolower($status));

        $map = [
            'disponibilă' => AvailabilityCalendar::STATUS_AVAILABLE,
            'disponibila' => AvailabilityCalendar::STATUS_AVAILABLE,
            'disponibil' => AvailabilityCalendar::STATUS_AVAILABLE,
            'available' => AvailabilityCalendar::STATUS_AVAILABLE,
            'în așteptare' => AvailabilityCalendar::STATUS_PENDING,
            'in asteptare' => AvailabilityCalendar::STATUS_PENDING,
            'pending' => AvailabilityCalendar::STATUS_PENDING,
            'indisponibilă' => AvailabilityCalendar::STATUS_UNAVAILABLE,
            'indisponibila' => AvailabilityCalendar::STATUS_UNAVAILABLE,
            'unavailable' => AvailabilityCalendar::STATUS_UNAVAILABLE,
        ];

        return $map[$status] ?? AvailabilityCalendar::STATUS_AVAILABLE;
    }
}
