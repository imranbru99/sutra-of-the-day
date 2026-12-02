<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\SuttaCard::query()->updateOrCreate(
            ['sutta_name' => 'Text 1'],
            [
                'sutta_name' => 'Text 1',
                'collection' => 'Collection 1',
                'shown_on' => '2026-12-02',
                'aloud_line' => 'Line to read 1',
                'tradition' => 'theravada',
                'read_aloud' => true,
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\SuttaCard::query()->updateOrCreate(
            ['sutta_name' => 'Text 2'],
            [
                'sutta_name' => 'Text 2',
                'collection' => 'Collection 2',
                'shown_on' => '2026-12-03',
                'aloud_line' => 'Line to read 2',
                'tradition' => 'mahayana',
                'read_aloud' => false,
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\SuttaCard::query()->updateOrCreate(
            ['sutta_name' => 'Text 3'],
            [
                'sutta_name' => 'Text 3',
                'collection' => 'Collection 3',
                'shown_on' => '2026-12-04',
                'aloud_line' => 'Line to read 3',
                'tradition' => 'theravada',
                'read_aloud' => true,
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'sitter',
                'place_name' => 'Suttaday Center',
                'reach' => 'desk1@sutra-of-the-day.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'teacher',
                'place_name' => 'Suttaday Center',
                'reach' => 'desk2@sutra-of-the-day.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'novice',
                'place_name' => 'Suttaday Center',
                'reach' => 'desk3@sutra-of-the-day.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
    }
}
