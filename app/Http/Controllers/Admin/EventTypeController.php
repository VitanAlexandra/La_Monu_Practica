<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventType;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EventTypeController extends Controller
{
    public function index()
    {
        $eventTypes = EventType::orderBy('sort_order')->paginate(15);
        return view('admin.events.index', compact('eventTypes'));
    }

    public function create()
    {
        return view('admin.events.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|file|image|mimes:jpeg,png,jpg,webp,svg|max:102400',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'required|boolean',
        ]);

        $slug = Str::slug($validated['name']);
        if (EventType::where('slug', $slug)->exists()) {
            $slug = $slug . '-' . uniqid();
        }

        $eventData = [
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'status' => $validated['status'],
        ];

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            if (!file_exists(public_path('uploads/events'))) {
                mkdir(public_path('uploads/events'), 0755, true);
            }
            $image->move(public_path('uploads/events'), $imageName);
            $eventData['image_path'] = 'uploads/events/' . $imageName;
        }

        EventType::create($eventData);

        return redirect()->route('admin.events.index')->with('success', 'Tip de eveniment adăugat cu succes!');
    }

    public function edit(EventType $eventType)
    {
        return view('admin.events.edit', compact('eventType'));
    }

    public function update(Request $request, EventType $eventType)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|file|image|mimes:jpeg,png,jpg,webp,svg|max:102400',
            'remove_image' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'required|boolean',
        ]);

        $slug = Str::slug($validated['name']);
        if (EventType::where('slug', $slug)->where('id', '!=', $eventType->id)->exists()) {
            $slug = $slug . '-' . uniqid();
        }

        $eventData = [
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'status' => $validated['status'],
        ];

        if (!empty($validated['remove_image'])) {
            $this->deleteEventImage($eventType->image_path);
            $eventData['image_path'] = null;
        }

        if ($request->hasFile('image')) {
            $this->deleteEventImage($eventType->image_path);
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            if (!file_exists(public_path('uploads/events'))) {
                mkdir(public_path('uploads/events'), 0755, true);
            }
            $image->move(public_path('uploads/events'), $imageName);
            $eventData['image_path'] = 'uploads/events/' . $imageName;
        }

        $eventType->update($eventData);

        return redirect()->route('admin.events.index')->with('success', 'Tipul de eveniment a fost actualizat cu succes!');
    }

    public function destroy(EventType $eventType)
    {
        $this->deleteEventImage($eventType->image_path);
        $eventType->delete();

        return redirect()->route('admin.events.index')->with('success', 'Tipul de eveniment a fost șters cu succes!');
    }

    private function deleteEventImage(?string $imagePath): void
    {
        if ($imagePath && file_exists(public_path($imagePath))) {
            @unlink(public_path($imagePath));
        }
    }
}
