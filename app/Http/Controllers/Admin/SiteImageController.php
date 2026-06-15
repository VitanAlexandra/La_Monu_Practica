<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;

class SiteImageController extends Controller
{
    protected array $imageKeys = [
        'home_hero' => 'Acasă Hero',
        'about_hero' => 'Despre noi Hero',
        'services_hero' => 'Servicii Hero',
        'events_hero' => 'Evenimente Hero',
        'gallery_hero' => 'Galerie Hero',
        'menu_hero' => 'Meniu Hero',
        'reservations_hero' => 'Rezervări Hero',
        'contact_hero' => 'Contact Hero',
    ];

    protected array $fallbackImages = [
        'home_hero' => 'images/hero/fon_img.jpg',
        'about_hero' => 'images/hero/fon_img2.JPG',
        'services_hero' => 'images/hero/fon_img3.JPG',
        'events_hero' => 'images/hero/fon_img4.JPG',
        'gallery_hero' => 'images/hero/fon_img5.JPG',
        'menu_hero' => 'images/hero/fon_img6.JPG',
        'reservations_hero' => 'images/hero/fon_img7.JPG',
        'contact_hero' => 'images/hero/hero_4.JPG',
    ];

    public function index()
    {
        if (! file_exists(public_path('storage')) && ! is_link(public_path('storage'))) {
            Artisan::call('storage:link');
        }

        $siteImages = SiteImage::whereIn('key', array_keys($this->imageKeys))
            ->get()
            ->keyBy('key');

        return view('admin.site-images.index', [
            'siteImages' => $siteImages,
            'imageKeys' => $this->imageKeys,
            'fallbackImages' => $this->fallbackImages,
        ]);
    }

    public function update(Request $request)
    {
        $rules = [];

        foreach (array_keys($this->imageKeys) as $key) {
            $rules["images.{$key}"] = ['nullable', 'image', 'max:102400'];
        }

        $request->validate($rules);

        foreach ($this->imageKeys as $key => $label) {
            $file = $request->file("images.{$key}");
            if (! $file) {
                continue;
            }

            $filename = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
            $path = $file->storeAs('site-images', $filename, 'public');

            $siteImage = SiteImage::firstOrNew(['key' => $key]);
            $oldPath = $siteImage->image_path;
            $siteImage->label = $label;
            $siteImage->image_path = $path;
            $siteImage->save();

            if ($oldPath && $oldPath !== $path && Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }
        }

        return back()->with('success', 'Imaginile site au fost actualizate cu succes.');
    }
}
