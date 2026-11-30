<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class EquipmentSeeder extends Seeder
{
    /**
     * Eight demonstration records cover every category and both availability
     * states so all report filters can be exercised immediately after setup.
     */
    public function run(): void
    {
        $admin = User::where('email', 'admin@pickleball.local')->firstOrFail();

        $records = [
            [
                'equipment_name' => 'Carbon Fiber Paddle',
                'category' => 'paddles',
                'unit_price' => 2899.00,
                'description' => '16 mm carbon fiber face, polymer honeycomb core, 7.8 oz weight, and a 4.25 inch grip for controlled spins.',
                'availability_status' => 'available',
            ],
            [
                'equipment_name' => 'Fiberglass Paddle',
                'category' => 'paddles',
                'unit_price' => 1699.00,
                'description' => 'Fiberglass face with a 15 mm polymer core, 8.1 oz weight, and an anti-slip cushioned grip.',
                'availability_status' => 'unavailable',
            ],
            [
                'equipment_name' => 'Indoor Pickleball Pack',
                'category' => 'balls',
                'unit_price' => 399.00,
                'description' => 'Pack of 6 indoor balls with 26 precision-drilled holes and a matte finish for consistent flights.',
                'availability_status' => 'available',
            ],
            [
                'equipment_name' => 'Outdoor Pickleball Pack',
                'category' => 'balls',
                'unit_price' => 499.00,
                'description' => 'Pack of 6 outdoor balls with 40 holes, all-weather plastic, and high visibility yellow colour.',
                'availability_status' => 'available',
            ],
            [
                'equipment_name' => 'Portable Pickleball Net',
                'category' => 'nets',
                'unit_price' => 5499.00,
                'description' => '22 ft tournament-size net with a steel frame, quick-lock joints, and a wheeled carry bag.',
                'availability_status' => 'available',
            ],
            [
                'equipment_name' => 'Replacement Net',
                'category' => 'nets',
                'unit_price' => 1899.00,
                'description' => 'Weather-resistant replacement net cord, 22 ft wide, with reinforced tape and attachment straps.',
                'availability_status' => 'unavailable',
            ],
            [
                'equipment_name' => 'Paddle Grip Tape',
                'category' => 'accessories',
                'unit_price' => 199.00,
                'description' => 'Moisture-absorbing overgrip tape, 1.8 mm thick, with perforated texture and adhesive end strip.',
                'availability_status' => 'available',
            ],
            [
                'equipment_name' => 'Pickleball Equipment Bag',
                'category' => 'accessories',
                'unit_price' => 1299.00,
                'description' => 'Paddle bag with 2 padded paddle sleeves, a ventilated shoe compartment, and water-resistant fabric.',
                'availability_status' => 'unavailable',
            ],
        ];

        foreach ($records as $record) {
            // updateOrCreate keeps the seeder idempotent while still letting a
            // user edit the demonstration data afterwards.
            \App\Models\Equipment::updateOrCreate(
                [
                    'user_id' => $admin->id,
                    'equipment_name' => $record['equipment_name'],
                ],
                $record
            );
        }
    }
}
