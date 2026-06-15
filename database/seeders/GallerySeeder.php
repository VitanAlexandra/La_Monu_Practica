<?php

namespace Database\Seeders;

use App\Models\Gallery;
use App\Models\GalleryCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $categories = GalleryCategory::where('status', 1)
            ->where('slug', '<>', 'toate')
            ->pluck('id', 'slug')
            ->toArray();

        $items = [
            [
                'title' => 'Ambient interior rafinat',
                'slug' => 'interior',
                'image' => 'images/gallery/g1.JPG',
                'status' => 1,
            ],
            [
                'title' => 'Decor elegant la eveniment',
                'slug' => 'decor',
                'image' => 'images/gallery/g2.JPG',
                'status' => 1,
            ],
            [
                'title' => 'Momente speciale de eveniment',
                'slug' => 'evenimente',
                'image' => 'images/gallery/g3.JPG',
                'status' => 1,
            ],
            [
                'title' => 'Detalii de grădină și lumină',
                'slug' => 'gradina',
                'image' => 'images/gallery/g4.JPG',
                'status' => 1,
            ],
        ];

        foreach ($items as $item) {
            if (!isset($categories[$item['slug']])) {
                continue;
            }

            Gallery::firstOrCreate(
                ['image' => $item['image']],
                [
                    'title' => $item['title'],
                    'category_id' => $categories[$item['slug']],
                    'status' => $item['status'],
                ]
            );
        }
    }
}
