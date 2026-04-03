<?php

namespace Database\Seeders;

use App\Models\Family;
use App\Models\Guest;
use Illuminate\Database\Seeder;

class RsvpDemoSeeder extends Seeder
{
    /**
     * Seed RSVP demo data for local and QA testing.
     */
    public function run(): void
    {
        $families = [
            [
                'name' => 'Família Oliveira',
                'guests' => [
                    ['name' => 'Raissa Oliveira', 'phone' => '43999990001', 'is_family_head' => true, 'rsvp_status' => 'pending'],
                    ['name' => 'Kawan Oliveira', 'phone' => null, 'is_family_head' => false, 'rsvp_status' => 'pending'],
                    ['name' => 'Bia Oliveira', 'phone' => null, 'is_family_head' => false, 'rsvp_status' => 'pending', 'child_age' => 7],
                ],
            ],
            [
                'name' => 'Família Santos',
                'guests' => [
                    ['name' => 'João Santos', 'phone' => '43999990002', 'is_family_head' => true, 'rsvp_status' => 'attending', 'dietary_restrictions' => 'none'],
                    ['name' => 'Maria Santos', 'phone' => null, 'is_family_head' => false, 'rsvp_status' => 'attending', 'dietary_restrictions' => 'lactose'],
                ],
            ],
            [
                'name' => 'Família Costa',
                'guests' => [
                    ['name' => 'Pedro Costa', 'phone' => '43999990003', 'is_family_head' => true, 'rsvp_status' => 'pending'],
                    ['name' => 'Ana Costa', 'phone' => null, 'is_family_head' => false, 'rsvp_status' => 'declined'],
                ],
            ],
        ];

        foreach ($families as $familyData) {
            $family = Family::query()->firstOrCreate([
                'name' => $familyData['name'],
            ]);

            foreach ($familyData['guests'] as $guestData) {
                Guest::query()->updateOrCreate(
                    [
                        'family_id' => $family->id,
                        'name' => $guestData['name'],
                    ],
                    [
                        'phone' => $guestData['phone'],
                        'is_family_head' => $guestData['is_family_head'],
                        'rsvp_status' => $guestData['rsvp_status'],
                        'dietary_restrictions' => $guestData['dietary_restrictions'] ?? null,
                        'child_age' => $guestData['child_age'] ?? null,
                    ]
                );
            }
        }
    }
}
