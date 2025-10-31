<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Banner;

class BannerSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            [
                'title' => 'Experience Coastal Luxury',
                'subtitle' => 'Contemporary Beachfront Villas',
                'image' => 'banners/default1.jpg',
                'link_url' => null,
                'is_active' => true,
                'position' => 1,
            ],
            [
                'title' => 'Alpine Retreats',
                'subtitle' => 'Exclusive Mountain Properties',
                'image' => 'banners/default2.jpg',
                'link_url' => null,
                'is_active' => true,
                'position' => 2,
            ],
            [
                'title' => 'Island Paradises',
                'subtitle' => 'Tropical Villas & Estates',
                'image' => 'banners/default3.jpg',
                'link_url' => null,
                'is_active' => true,
                'position' => 3,
            ],
        ];

        foreach ($defaults as $data) {
            Banner::updateOrCreate(
                ['image' => $data['image']],
                $data
            );
        }
    }
}
