<?php

namespace Database\Seeders;

use App\Models\Image;
use App\Models\Property;
use Illuminate\Database\Seeder;

class ImageSeeder extends Seeder
{
    public function run(): void
    {
        $gallery = [
            'appartement' => [
                'https://images.unsplash.com/photo-1485547155770-c020fd3befe4?w=1200',
                'https://images.unsplash.com/photo-1494526585095-c41746248156?w=1200',
                'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?w=1200',
            ],
            'maison' => [
                'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?w=1200',
                'https://images.unsplash.com/photo-1494526585095-c41746248156?w=1200',
                'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?w=1200',
            ],
            'terrain' => [
                'https://images.unsplash.com/photo-1470770841072-f978cf4d019e?w=1200',
                'https://images.unsplash.com/photo-1469474968028-56623f02e42e?w=1200',
                'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?w=1200',
            ],
            'bureau' => [
                'https://images.unsplash.com/photo-1494526585095-c41746248156?w=1200',
                'https://images.unsplash.com/photo-1557804506-669a67965ba0?w=1200',
                'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?w=1200',
            ],
        ];

        Property::all()->each(function (Property $property) use ($gallery) {
            $images = $gallery[$property->category] ?? $gallery['appartement'];

            foreach ($images as $index => $url) {
                Image::create([
                    'property_id' => $property->id,
                    'url' => $url,
                    'is_primary' => $index === 0,
                ]);
            }
        });
    }
}
