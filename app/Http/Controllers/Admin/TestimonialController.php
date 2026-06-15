<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::paginate(12);
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        return view('admin.testimonials.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'text' => 'required|string',
            'event_type' => 'nullable|string|max:100',
            'status' => 'required|boolean',
        ]);

        Testimonial::create($validated);
        return redirect()->route('admin.testimonials.index')->with('success', 'Recenzie adăugată cu succes!');
    }

    public function edit(Testimonial $testimonial)
    {
        return view('admin.testimonials.edit', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'text' => 'required|string',
            'event_type' => 'nullable|string|max:100',
            'status' => 'required|boolean',
        ]);

        $testimonial->update($validated);
        return redirect()->route('admin.testimonials.index')->with('success', 'Recenzie actualizată cu succes!');
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();
        return redirect()->route('admin.testimonials.index')->with('success', 'Recenzie ștearsă cu succes!');
    }
}
