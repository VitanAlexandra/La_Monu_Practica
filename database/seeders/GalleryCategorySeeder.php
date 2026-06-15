<?php

namespace Database\Seeders;

use App\Models\GalleryCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GalleryCategorySeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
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
            GalleryCategory::firstOrCreate([
                'slug' => $item['slug'],
            ], [
                'name' => $item['name'],
                'status' => 1,
            ]);
        }
    }
}
