<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\GalleryCategory;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Models\AvailabilityCalendar;
use App\Models\ContactMessage;
use App\Models\EventType;
use App\Models\Reservation;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::where('status', 1)
            ->orderByDesc('created_at')
            ->get();
        $homeGalleries = Gallery::with('category')
            ->where('status', 1)
            ->orderByDesc('created_at')
            ->take(4)
            ->get();

        return view('site.index', compact('testimonials', 'homeGalleries'));
    }

    public function about()
    {
        $testimonials = Testimonial::where('status', 1)->orderByDesc('created_at')->take(3)->get();
        return view('site.about', compact('testimonials'));
    }

    public function services()
    {
        $services = Service::where('status', 1)->where('service_type', 'direct')->get();
        $thirdPartyServices = Service::where('status', 1)->where('service_type', 'third_party')->get();
        return view('site.servicii', compact('services', 'thirdPartyServices'));
    }

    public function events()
    {
        $eventTypes = EventType::where('status', 1)->orderBy('sort_order')->get();
        return view('site.evenimente', compact('eventTypes'));
    }

    public function gallery()
    {
        $galleryCategories = GalleryCategory::where('status', 1)
            ->where('slug', '<>', 'toate')
            ->orderBy('name')
            ->get();
        // Show all galleries in reverse chronological order (most recent first)
        // Do NOT group or sort by category for the "Toate" view.
        $galleries = Gallery::with('category')
            ->where('status', 1)
            ->orderByDesc('created_at')
            ->get();
        return view('site.galerie', compact('galleries', 'galleryCategories'));
    }

    public function menu()
    {
        $categories = MenuCategory::where('status', 1)
            ->where('name', '<>', 'Fără categorie')
            ->whereHas('items', function ($query) {
                $query->where('status', 1);
            })
            ->with(['items' => function ($query) {
                $query->where('status', 1)->orderBy('name');
            }])
            ->orderBy('name')
            ->get();

        $uncategorizedItems = MenuItem::where('status', 1)
            ->where(function ($query) {
                $query->whereNull('category_id')
                    ->orWhereHas('category', function ($query) {
                        $query->where('name', 'Fără categorie');
                    })
                    ->orWhereDoesntHave('category');
            })
            ->get();

        $totalActiveItems = MenuItem::where('status', 1)->count();

        return view('site.meniu', compact('categories', 'uncategorizedItems', 'totalActiveItems'));
    }

    public function reservations(Request $request)
    {
        $availability = AvailabilityCalendar::orderBy('date')->get();
        $eventTypes = EventType::where('status', 1)->orderBy('sort_order')->get();
        $calendar = $this->buildCalendar(now());

        $selectedEventTypeId = null;
        $tipSlug = $request->query('tip');
        if ($tipSlug) {
            $selectedEventType = EventType::where('slug', $tipSlug)->first();
            $selectedEventTypeId = $selectedEventType?->id;
        }

        return view('site.rezervari', compact('availability', 'eventTypes', 'calendar', 'selectedEventTypeId'));
    }

    public function submitReservation(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'email' => 'nullable|email|max:255',
            'event_type_id' => 'required|exists:event_types,id',
            'guests' => 'nullable|integer|min:1',
            'date' => 'nullable|date',
            'message' => 'nullable|string|max:1000',
            'privacy' => 'accepted',
        ]);

        try {
            $reservation = Reservation::create([
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'email' => $validated['email'] ?? null,
                'event_type_id' => $validated['event_type_id'],
                'guests' => $validated['guests'] ?? null,
                'date' => $validated['date'] ?? null,
                'message' => $validated['message'] ?? null,
                'status' => 'nouă',
            ]);

            if (!empty($validated['date'])) {
                AvailabilityCalendar::firstOrCreate([
                    'date' => $validated['date'],
                ], [
                    'status' => AvailabilityCalendar::STATUS_PENDING,
                ])->update(['status' => AvailabilityCalendar::STATUS_PENDING]);
            }

            return redirect()->route('site.reservations')->with('success', 'Cererea de rezervare a fost trimisă cu succes.');
        } catch (\Throwable $exception) {
            \Log::error('Reservation submission failed: ' . $exception->getMessage(), [
                'request' => $request->all(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'A apărut o eroare la salvarea cererii: ' . $exception->getMessage());
        }
    }

    public function contact()
    {
        return view('site.contact');
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'required|string|max:50',
            'message' => 'required|string|max:1000',
        ]);

        ContactMessage::create([
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
            'phone' => $validated['phone'],
            'message' => $validated['message'],
            'status' => 'new',
        ]);

        return back()->with('success', 'Mesajul tău a fost trimis cu succes. Îți vom răspunde cât mai curând.');
    }

    public function privacy()
    {
        return view('site.privacy');
    }

    private function buildCalendar($date)
    {
        $monthStart = $date->copy()->startOfMonth();
        $dayName = $monthStart->dayOfWeekIso;
        $firstDayIndex = $dayName === 7 ? 6 : $dayName - 1;
        $daysInMonth = $monthStart->daysInMonth;
        $availability = AvailabilityCalendar::orderBy('date')->pluck('status', 'date')->toArray();

        $days = [];
        for ($i = 0; $i < $firstDayIndex; $i++) {
            $days[] = ['empty' => true];
        }

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $entryDate = $monthStart->copy()->day($day)->toDateString();
            $status = $availability[$entryDate] ?? AvailabilityCalendar::STATUS_AVAILABLE;
            $days[] = [
                'day' => $day,
                'date' => $entryDate,
                'status' => $status,
            ];
        }

        return [
            'monthLabel' => $this->romanianMonthName($monthStart->format('F')) . ' ' . $monthStart->year,
            'days' => $days,
        ];
    }

    private function romanianMonthName($englishMonth)
    {
        $months = [
            'January' => 'IANUARIE',
            'February' => 'FEBRUARIE',
            'March' => 'MARTIE',
            'April' => 'APRILIE',
            'May' => 'MAI',
            'June' => 'IUNIE',
            'July' => 'IULIE',
            'August' => 'AUGUST',
            'September' => 'SEPTEMBRIE',
            'October' => 'OCTOMBRIE',
            'November' => 'NOIEMBRIE',
            'December' => 'DECEMBRIE',
        ];

        return $months[$englishMonth] ?? strtoupper($englishMonth);
    }
}
