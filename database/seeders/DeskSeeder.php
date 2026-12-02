<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\SatsangNight::query()->updateOrCreate(
            ['circle_name' => 'Circle 1'],
            [
                'circle_name' => 'Circle 1',
                'text_name' => 'Text 1',
                'host_name' => 'Host 1',
                'next_on' => '2026-12-02',
                'seats' => 3,
                'bhajan' => true,
                'topic' => 'Notes for topic on record 1.'
            ]
        );
        \App\Models\SatsangNight::query()->updateOrCreate(
            ['circle_name' => 'Circle 2'],
            [
                'circle_name' => 'Circle 2',
                'text_name' => 'Text 2',
                'host_name' => 'Host 2',
                'next_on' => '2026-12-03',
                'seats' => 7,
                'bhajan' => false,
                'topic' => 'Notes for topic on record 2.'
            ]
        );
        \App\Models\SatsangNight::query()->updateOrCreate(
            ['circle_name' => 'Circle 3'],
            [
                'circle_name' => 'Circle 3',
                'text_name' => 'Text 3',
                'host_name' => 'Host 3',
                'next_on' => '2026-12-04',
                'seats' => 11,
                'bhajan' => true,
                'topic' => 'Notes for topic on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'family',
                'place_name' => 'Satsanghall Temple',
                'reach' => 'desk1@hindu-community.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'priest',
                'place_name' => 'Satsanghall Temple',
                'reach' => 'desk2@hindu-community.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'volunteer',
                'place_name' => 'Satsanghall Temple',
                'reach' => 'desk3@hindu-community.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Hinduism desk.',
            ]
        );
    }
}
