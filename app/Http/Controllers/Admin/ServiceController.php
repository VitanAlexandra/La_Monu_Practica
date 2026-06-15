<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $directServices = Service::where('service_type', 'direct')->paginate(12, ['*'], 'direct_page');
        $thirdPartyServices = Service::where('service_type', 'third_party')->paginate(12, ['*'], 'third_party_page');
        return view('admin.services.index', compact('directServices', 'thirdPartyServices'));
    }

    public function create()
    {
        $serviceType = request('type', 'direct'); // default to 'direct'
        return view('admin.services.create', compact('serviceType'));
    }

    public function store(Request $request)
    {
        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            // allow up to 100 MB (102400 KB)
            'image' => 'nullable|file|image|mimes:jpg,jpeg,png,webp,svg|max:102400',
            'status' => 'required|boolean',
            'service_type' => 'required|in:direct,third_party',
        ];

        $messages = [
            'image.max' => 'Imaginea nu trebuie să fie mai mare de 100 MB.',
            'image.image' => 'Fișierul trebuie să fie o imagine validă.',
            'image.mimes' => 'Imaginea trebuie să fie JPG, PNG, WEBP sau SVG.',
        ];

        $validated = $request->validate($rules, $messages);

        $serviceData = [
            'title' => $validated['title'],
            'description' => $validated['description'],
            'status' => $validated['status'],
            'service_type' => $validated['service_type'],
        ];

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            if (!file_exists(public_path('uploads/services'))) {
                mkdir(public_path('uploads/services'), 0755, true);
            }
            $image->move(public_path('uploads/services'), $imageName);
            $serviceData['image_path'] = 'uploads/services/' . $imageName;
        }

        Service::create($serviceData);

        return redirect()->route('admin.services.index')->with('success', 'Serviciu adăugat cu succes!');
    }

    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            // allow up to 100 MB (102400 KB)
            'image' => 'nullable|file|image|mimes:jpg,jpeg,png,webp,svg|max:102400',
            'remove_image' => 'nullable|boolean',
            'status' => 'required|boolean',
            'service_type' => 'required|in:direct,third_party',
        ];

        $messages = [
            'image.max' => 'Imaginea nu trebuie să fie mai mare de 100 MB.',
            'image.image' => 'Fișierul trebuie să fie o imagine validă.',
            'image.mimes' => 'Imaginea trebuie să fie JPG, PNG, WEBP sau SVG.',
        ];

        $validated = $request->validate($rules, $messages);

        $serviceData = [
            'title' => $validated['title'],
            'description' => $validated['description'],
            'status' => $validated['status'],
            'service_type' => $validated['service_type'],
        ];

        if (!empty($validated['remove_image'])) {
            $this->deleteServiceImage($service->image_path);
            $serviceData['image_path'] = null;
        }

        if ($request->hasFile('image')) {
            $this->deleteServiceImage($service->image_path);

            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            if (!file_exists(public_path('uploads/services'))) {
                mkdir(public_path('uploads/services'), 0755, true);
            }
            $image->move(public_path('uploads/services'), $imageName);
            $serviceData['image_path'] = 'uploads/services/' . $imageName;
        }

        $service->update($serviceData);

        return redirect()->route('admin.services.index')->with('success', 'Serviciu actualizat cu succes!');
    }

    private function deleteServiceImage(?string $imagePath): void
    {
        if ($imagePath && file_exists(public_path($imagePath))) {
            @unlink(public_path($imagePath));
        }
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('admin.services.index')->with('success', 'Serviciu șters cu succes!');
    }
}
