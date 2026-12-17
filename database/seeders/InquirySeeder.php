<?php

namespace Database\Seeders;

use App\Models\Inquiry;
use App\Models\Property;
use Illuminate\Database\Seeder;

class InquirySeeder extends Seeder
{
    public function run(): void
    {
        // Pehli property ki ID fetch karna agar available ho
        $propertyId = Property::first()?->id;

        $inquiries = [
            [
                'property_id' => $propertyId,
                'name'        => 'Ali Khan',
                'email'       => 'ali.khan@example.com',
                'phone'       => '+92 300 1234567',
                'message'     => 'I am interested in this property. Please share the complete payment plan and visiting hours.',
                'status'      => 'new',
            ],
            [
                'property_id' => $propertyId,
                'name'        => 'Ahmed Raza',
                'email'       => 'ahmed.raza@example.com',
                'phone'       => '+92 321 9876543',
                'message'     => 'Is the price negotiable? I want to visit the location this weekend.',
                'status'      => 'contacted',
            ],
            [
                'property_id' => null,
                'name'        => 'Fatima Noor',
                'email'       => 'fatima.noor@example.com',
                'phone'       => '+92 333 5554433',
                'message'     => 'Looking for a 5 Marla residential plot in the same society. Do you have any available?',
                'status'      => 'resolved',
            ],
        ];

        foreach ($inquiries as $inquiry) {
            Inquiry::create($inquiry);
        }
    }
}
