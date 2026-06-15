<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\GalleryCategory;
use Illuminate\Http\UploadedFile;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::with('category')->paginate(12);
        return view('admin.gallery.index', compact('galleries'));
    }

    public function create()
    {
        $categories = $this->getGalleryCategories();
        return view('admin.gallery.create', compact('categories'));
    }

    private function getGalleryCategories()
    {
        $this->ensureDefaultGalleryCategories();
        return GalleryCategory::where('status', 1)
            ->where('slug', '<>', 'toate')
            ->orderBy('name')
            ->get();
    }

    private function ensureDefaultGalleryCategories()
    {
        $defaults = [
            ['name' => 'Toate', 'slug' => 'toate'],
            ['name' => 'Interior', 'slug' => 'interior'],
            ['name' => 'Grădină', 'slug' => 'gradina'],
            ['name' => 'Decor', 'slug' => 'decor'],
            ['name' => 'Evenimente', 'slug' => 'evenimente'],
            ['name' => 'Detalii', 'slug' => 'detalii'],
        ];

        foreach ($defaults as $item) {
            GalleryCategory::firstOrCreate(
                ['slug' => $item['slug']],
                ['name' => $item['name'], 'status' => 1]
            );
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'category_id' => 'required|exists:gallery_categories,id',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:102400',
            'status' => 'required|boolean',
        ]);

        $imagePath = $this->saveOptimizedGalleryImage($request->file('image'));

        Gallery::create([
            'title' => $validated['title'],
            'category_id' => $validated['category_id'],
            'image' => $imagePath,
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.gallery.index')->with('success', 'Imagine adăugată cu succes!');
    }

    public function edit(Gallery $gallery)
    {
        $categories = $this->getGalleryCategories();
        return view('admin.gallery.edit', compact('gallery', 'categories'));
    }

    private function saveOptimizedGalleryImage(UploadedFile $file)
    {
        $directory = public_path('uploads/gallery');
        if (!file_exists($directory)) {
            mkdir($directory, 0755, true);
        }

        $name = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $name = preg_replace('/[^A-Za-z0-9_.-]/', '_', $name);
        $mime = $file->getMimeType();
        $extension = strtolower($file->extension());

        if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp'])) {
            $extension = 'jpg';
        }

        $filename = time() . '_' . $name . '.' . $extension;
        $savePath = $directory . DIRECTORY_SEPARATOR . $filename;

        $maxWidth = 1920;
        $quality = 85;

        $source = null;
        switch ($extension) {
            case 'png':
                if (function_exists('imagecreatefrompng')) {
                    $source = imagecreatefrompng($file->getPathname());
                }
                break;
            case 'webp':
                if (function_exists('imagecreatefromwebp')) {
                    $source = imagecreatefromwebp($file->getPathname());
                }
                break;
            default:
                if (function_exists('imagecreatefromjpeg')) {
                    $source = imagecreatefromjpeg($file->getPathname());
                    $extension = 'jpg';
                }
                break;
        }

        if (!$source) {
            $file->move($directory, $filename);
            return 'uploads/gallery/' . $filename;
        }

        $width = imagesx($source);
        $height = imagesy($source);
        $targetWidth = $width;
        $targetHeight = $height;

        if ($width > $maxWidth) {
            $targetWidth = $maxWidth;
            $targetHeight = (int) round($height * ($maxWidth / $width));
        }

        $destination = imagecreatetruecolor($targetWidth, $targetHeight);

        if (in_array($extension, ['png', 'webp'])) {
            imagealphablending($destination, false);
            imagesavealpha($destination, true);
        }

        imagecopyresampled($destination, $source, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);

        switch ($extension) {
            case 'png':
                imagepng($destination, $savePath, 6);
                break;
            case 'webp':
                imagewebp($destination, $savePath, $quality);
                break;
            default:
                imagejpeg($destination, $savePath, $quality);
                break;
        }

        imagedestroy($source);
        imagedestroy($destination);

        return 'uploads/gallery/' . $filename;
    }

    public function update(Request $request, Gallery $gallery)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'category_id' => 'required|exists:gallery_categories,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:102400',
            'status' => 'required|boolean',
        ]);

        if ($request->hasFile('image')) {
            $oldPath = public_path($gallery->image);
            if ($gallery->image && file_exists($oldPath)) {
                unlink($oldPath);
            }

            $validated['image'] = $this->saveOptimizedGalleryImage($request->file('image'));
        }

        $gallery->update($validated);
        return redirect()->route('admin.gallery.index')->with('success', 'Imagine actualizată cu succes!');
    }

    public function destroy(Gallery $gallery)
    {
        $oldPath = public_path($gallery->image);
        if (file_exists($oldPath)) {
            unlink($oldPath);
        }

        $gallery->delete();
        return redirect()->route('admin.gallery.index')->with('success', 'Imagine ștearsă cu succes!');
    }
}
