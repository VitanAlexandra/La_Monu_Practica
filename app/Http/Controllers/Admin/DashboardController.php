<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AvailabilityCalendar;
use App\Models\ContactMessage;
use App\Models\Gallery;
use App\Models\MenuItem;
use App\Models\Reservation;
use App\Models\Service;
use App\Models\Testimonial;

class DashboardController extends Controller
{
    public function index()
    {
        // Get counts for statistics
        $reservations = Reservation::count();
        $messages = ContactMessage::count();
        $galleries = Gallery::count();
        $testimonials = Testimonial::where('status', 1)->count();
        $services = Service::where('status', 1)->count();
        $menuItems = MenuItem::count();
        $unavailableDates = AvailabilityCalendar::where('status', 'unavailable')->count();

        // Get latest reservations (only last 3)
        $latestReservations = Reservation::with('eventType')
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        // Get recent messages (last 5)
        $recentMessages = ContactMessage::orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'reservations',
            'messages',
            'galleries',
            'testimonials',
            'services',
            'menuItems',
            'unavailableDates',
            'latestReservations',
            'recentMessages'
        ));
    }
}
