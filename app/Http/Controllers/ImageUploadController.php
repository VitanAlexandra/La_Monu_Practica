<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;

class ImageUploadController extends Controller
{
    protected function categories(): array
    {
        return [
            'menu' => 'Meniu',
            'gallery' => 'Galerie',
            'gallery/categories' => 'Galerie Categorii',
            'services' => 'Servicii',
            'testimonials' => 'Testimoniale',
            'events' => 'Evenimente',
            'reservations' => 'Rezervări',
            'faq' => 'FAQ',
            'contact' => 'Contact',
        ];
    }

    public function index()
    {
        $categories = $this->categories();
        $images = [];

        foreach ($categories as $path => $label) {
            $directory = public_path("images/{$path}");
            $images[$path] = [];

            if (File::exists($directory)) {
                $images[$path] = collect(File::files($directory))->map(fn ($file) => $file->getFilename())->all();
            }
        }

        return view('images.upload', compact('categories', 'images'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category' => ['required', Rule::in(array_keys($this->categories()))],
            'image' => ['required', 'image', 'max:102400'],
        ]);

        $destination = public_path('images/' . $data['category']);

        if (!File::exists($destination)) {
            File::makeDirectory($destination, 0755, true);
        }

        $filename = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $request->file('image')->getClientOriginalName());
        $request->file('image')->move($destination, $filename);

        return redirect()->route('images.index')->with('status', 'Imaginea a fost încărcată cu succes.');
    }
}
