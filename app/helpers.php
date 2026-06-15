<?php

use App\Models\SiteImage;
use Illuminate\Support\Facades\Schema;

if (! function_exists('site_image')) {
    function site_image(string $key, ?string $fallback = null): ?string
    {
        try {
            if (! Schema::hasTable('site_images')) {
                return $fallback;
            }

            static $cache = [];

            if (array_key_exists($key, $cache)) {
                return $cache[$key];
            }

            $image = SiteImage::where('key', $key)->first();

            if ($image && $image->image_path) {
                $cache[$key] = 'storage/' . ltrim($image->image_path, '/');
            } else {
                $cache[$key] = $fallback;
            }

            return $cache[$key];
        } catch (\Throwable $e) {
            return $fallback;
        }
    }
}
