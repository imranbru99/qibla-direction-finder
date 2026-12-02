<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\QiblaFix::query()->updateOrCreate(
            ['place_name' => 'Place 1'],
            [
                'place_name' => 'Place 1',
                'bearing' => 'Bearing 1',
                'fixed_on' => '2026-12-02',
                'method_name' => 'great circle',
                'confirmed' => true,
                'city_name' => 'City 1',
                'note' => 'Notes for how you checked on record 1.'
            ]
        );
        \App\Models\QiblaFix::query()->updateOrCreate(
            ['place_name' => 'Place 2'],
            [
                'place_name' => 'Place 2',
                'bearing' => 'Bearing 2',
                'fixed_on' => '2026-12-03',
                'method_name' => 'mosque mark',
                'confirmed' => false,
                'city_name' => 'City 2',
                'note' => 'Notes for how you checked on record 2.'
            ]
        );
        \App\Models\QiblaFix::query()->updateOrCreate(
            ['place_name' => 'Place 3'],
            [
                'place_name' => 'Place 3',
                'bearing' => 'Bearing 3',
                'fixed_on' => '2026-12-04',
                'method_name' => 'known qibla',
                'confirmed' => true,
                'city_name' => 'City 3',
                'note' => 'Notes for how you checked on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'household',
                'place_name' => 'Qiblaline Masjid',
                'reach' => 'desk1@qibla-direction-finder.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'imam',
                'place_name' => 'Qiblaline Masjid',
                'reach' => 'desk2@qibla-direction-finder.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'teacher',
                'place_name' => 'Qiblaline Masjid',
                'reach' => 'desk3@qibla-direction-finder.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Islam desk.',
            ]
        );
    }
}
