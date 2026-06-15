<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ThirdPartyServicesSeeder extends Seeder
{
    public function run(): void
    {
        $thirdPartyServices = [
            [
                'title' => 'Bar Dulce',
                'description' => 'Un spațiu frumos prezentat, care adaugă delicatețe și culoare evenimentului.',
                'image_path' => 'images/gallery/g1.JPG',
                'service_type' => 'third_party',
                'status' => true,
            ],
            [
                'title' => 'Tortul Miresei',
                'description' => 'Un moment central al serii, pregătit în funcție de preferințele și stilul vostru.',
                'image_path' => 'images/gallery/g2.JPG',
                'service_type' => 'third_party',
                'status' => true,
            ],
            [
                'title' => 'Decor',
                'description' => 'De la accente florale până la concepte vizuale complete, decorul poate fi adaptat atmosferei pe care vreți să o creați.',
                'image_path' => 'images/gallery/g3.JPG',
                'service_type' => 'third_party',
                'status' => true,
            ],
        ];

        foreach ($thirdPartyServices as $service) {
            Service::firstOrCreate(
                ['title' => $service['title']],
                $service
            );
        }
    }
}
