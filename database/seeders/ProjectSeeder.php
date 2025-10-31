<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Seed the application's projects.
     */
    public function run(): void
    {
        $projects = [
            [
                'title' => 'Contemporary Beachfront Villa',
                'description' => 'Stunning modern architecture with panoramic ocean views and private beach access.',
                'images' => [
                    'projects/images/1761906266_69048e5a598a4.jpg',
                    'projects/images/1761906266_69048e5a5a42e.jpg',
                    'projects/images/1761906266_69048e5a5a968.jpg',
                ],
                'brochure' => 'projects/brochures/1761906266_69048e5a5b402.pdf',
                'is_featured' => true,
                'is_completed' => true,
                'is_ongoing' => false,
                'location' => 'Malibu, California',
                'features_amenities' => ['Infinity Pool', 'Private Beach', 'Smart Home'],
                'bedrooms' => 5,
                'bathrooms' => 6,
                'sqft' => 8500,
                'year_built' => 2022,
                'property_type' => 'Beachfront',
            ],
            [
                'title' => 'Mediterranean Paradise',
                'description' => 'Elegant villa with infinity pool overlooking the Mediterranean Sea.',
                'images' => [
                    'projects/images/1761906352_69048eb0cb248.jpg',
                    'projects/images/1761906352_69048eb0cba18.jpg',
                    'projects/images/1761906352_69048eb0cc036.jpg',
                ],
                'brochure' => 'projects/brochures/1761906352_69048eb0d401c.pdf',
                'is_featured' => true,
                'is_completed' => false,
                'is_ongoing' => true,
                'location' => 'French Riviera, France',
                'features_amenities' => ['Wine Cellar', 'Spa', 'Private Dock'],
                'bedrooms' => 6,
                'bathrooms' => 7,
                'sqft' => 9200,
                'year_built' => 2024,
                'property_type' => 'Coastal',
            ],
            [
                'title' => 'Alpine Luxury Retreat',
                'description' => 'Mountain masterpiece with ski-in/ski-out access and breathtaking views.',
                'images' => [
                    'projects/images/1761906352_69048eb0d340e.jpg',
                    'projects/images/1761906352_69048eb0d39b8.jpg',
                    'projects/images/1761906352_69048eb0cb248.jpg',
                ],
                'brochure' => null,
                'is_featured' => false,
                'is_completed' => false,
                'is_ongoing' => true,
                'location' => 'Aspen, Colorado',
                'features_amenities' => ['Heated Pool', 'Home Theater', 'Gym'],
                'bedrooms' => 7,
                'bathrooms' => 8,
                'sqft' => 12000,
                'year_built' => 2021,
                'property_type' => 'Mountain',
            ],
            [
                'title' => 'Urban Oasis Mansion',
                'description' => 'Contemporary estate with smart home technology and resort-style amenities.',
                'images' => [
                    'projects/images/1761906266_69048e5a598a4.jpg',
                    'projects/images/1761906352_69048eb0cb248.jpg',
                ],
                'brochure' => null,
                'is_featured' => true,
                'is_completed' => true,
                'is_ongoing' => false,
                'location' => 'Beverly Hills, California',
                'features_amenities' => ['Tennis Court', 'Guest House', 'CCTV'],
                'bedrooms' => 8,
                'bathrooms' => 10,
                'sqft' => 15000,
                'year_built' => 2019,
                'property_type' => 'Urban',
            ],
            [
                'title' => 'Tropical Island Estate',
                'description' => 'Private beachfront estate surrounded by lush tropical gardens.',
                'images' => [
                    'projects/images/1761906266_69048e5a5a968.jpg',
                    'projects/images/1761906352_69048eb0d39b8.jpg',
                ],
                'brochure' => null,
                'is_featured' => true,
                'is_completed' => false,
                'is_ongoing' => true,
                'location' => 'Maui, Hawaii',
                'features_amenities' => ['Private Dock', 'Infinity Pool', 'Outdoor Pavilions'],
                'bedrooms' => 6,
                'bathrooms' => 7,
                'sqft' => 10500,
                'year_built' => 2020,
                'property_type' => 'Island',
            ],
            [
                'title' => 'Desert Modern Masterpiece',
                'description' => 'Mid-century modern inspired villa with desert landscape integration.',
                'images' => [
                    'projects/images/1761906266_69048e5a5a42e.jpg',
                    'projects/images/1761906352_69048eb0cc036.jpg',
                ],
                'brochure' => null,
                'is_featured' => false,
                'is_completed' => true,
                'is_ongoing' => false,
                'location' => 'Palm Springs, California',
                'features_amenities' => ['Outdoor Kitchen', 'Smart Home', 'Garage'],
                'bedrooms' => 4,
                'bathrooms' => 5,
                'sqft' => 6800,
                'year_built' => 2018,
                'property_type' => 'Urban',
            ],
            [
                'title' => 'Hamptons Beach Estate',
                'description' => 'Classic coastal elegance with modern amenities.',
                'images' => [
                    'projects/images/1761906352_69048eb0cb248.jpg',
                ],
                'brochure' => null,
                'is_featured' => true,
                'is_completed' => true,
                'is_ongoing' => false,
                'location' => 'The Hamptons, New York',
                'features_amenities' => ['Private Beach', 'Pool House', 'Garden'],
                'bedrooms' => 7,
                'bathrooms' => 8,
                'sqft' => 11200,
                'year_built' => 2023,
                'property_type' => 'Beachfront',
            ],
            [
                'title' => 'Swiss Alpine Chalet',
                'description' => 'Luxurious chalet with panoramic mountain views.',
                'images' => [
                    'projects/images/1761906352_69048eb0d340e.jpg',
                ],
                'brochure' => null,
                'is_featured' => false,
                'is_completed' => false,
                'is_ongoing' => true,
                'location' => 'Zermatt, Switzerland',
                'features_amenities' => ['Spa', 'Wine Cellar', 'Cinema Room'],
                'bedrooms' => 6,
                'bathrooms' => 7,
                'sqft' => 9500,
                'year_built' => 2022,
                'property_type' => 'Mountain',
            ],
            [
                'title' => 'Caribbean Paradise Villa',
                'description' => 'Secluded beachfront villa with turquoise water views.',
                'images' => [
                    'projects/images/1761906352_69048eb0cba18.jpg',
                ],
                'brochure' => null,
                'is_featured' => true,
                'is_completed' => false,
                'is_ongoing' => true,
                'location' => 'Turks and Caicos',
                'features_amenities' => ['Private Dock', 'Infinity Pool', 'Garden'],
                'bedrooms' => 5,
                'bathrooms' => 6,
                'sqft' => 7800,
                'year_built' => 2021,
                'property_type' => 'Island',
            ],
            [
                'title' => 'Manhattan Sky Villa',
                'description' => 'Exclusive penthouse with 360-degree city views.',
                'images' => [
                    'projects/images/1761906266_69048e5a598a4.jpg',
                ],
                'brochure' => null,
                'is_featured' => true,
                'is_completed' => true,
                'is_ongoing' => false,
                'location' => 'New York City, New York',
                'features_amenities' => ['Rooftop Terrace', 'Concierge', 'Elevator'],
                'bedrooms' => 5,
                'bathrooms' => 6,
                'sqft' => 8200,
                'year_built' => 2017,
                'property_type' => 'Penthouse',
            ],
        ];

        foreach ($projects as $projectData) {
            Project::updateOrCreate(
                ['title' => $projectData['title']],
                $projectData
            );
        }
    }
}


