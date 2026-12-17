<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Property;
use App\Models\Category;
use App\Models\PropertyImage;

class PropertySeeder extends Seeder
{
    public function run(): void
    {
        // 1. Categories check ya create karna
        $houseCategory = Category::firstOrCreate(
            ['slug' => 'house'],
            ['name' => 'House']
        );

        $apartmentCategory = Category::firstOrCreate(
            ['slug' => 'apartment'],
            ['name' => 'Apartment']
        );

        $plotCategory = Category::firstOrCreate(
            ['slug' => 'plot'],
            ['name' => 'Plot']
        );

        // 2. Property 1: Luxury Villa (Sale)
        $property1 = Property::create([
            'category_id' => $houseCategory->id,
            'title'       => 'Luxury Brand New Villa in Sector G-13',
            'description' => 'A stunning brand new luxury villa featuring high-end finishes, spacious bedrooms, modern kitchen, and a landscaped lawn in a peaceful neighborhood of Islamabad.',
            'price'       => 85000000.00,
            'location'    => 'Sector G-13/4, Islamabad',
            'bedrooms'    => 5,
            'bathrooms'   => 6,
            'area'        => '1 Kanal',
            'type'        => 'sale',
            'status'      => 'available',
        ]);

        PropertyImage::create([
            'property_id' => $property1->id,
            'image'       => 'default-property-1.jpg',
            'is_primary'  => true,
        ]);

        // 3. Property 2: Executive Apartment (Rent)
        $property2 = Property::create([
            'category_id' => $apartmentCategory->id,
            'title'       => 'Fully Furnished Executive Apartment',
            'description' => 'Beautiful executive apartment available for rent with 24/7 security, lift backup, high-speed internet wiring, and dedicated car parking in Bahria Town.',
            'price'       => 120000.00,
            'location'    => 'Phase 7, Bahria Town, Rawalpindi',
            'bedrooms'    => 2,
            'bathrooms'   => 2,
            'area'        => '1200 Sq. Ft.',
            'type'        => 'rent',
            'status'      => 'available',
        ]);

        PropertyImage::create([
            'property_id' => $property2->id,
            'image'       => 'apartment-cover.jpg',
            'is_primary'  => true,
        ]);
    }
}
