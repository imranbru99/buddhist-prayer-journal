<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\MettaPage::query()->updateOrCreate(
            ['page_title' => 'Page 1'],
            [
                'page_title' => 'Page 1',
                'offered_on' => '2026-12-02',
                'included_who' => 'Included 1',
                'minutes' => 3,
                'private' => true,
                'tradition' => 'theravada',
                'words' => 'Notes for words on record 1.'
            ]
        );
        \App\Models\MettaPage::query()->updateOrCreate(
            ['page_title' => 'Page 2'],
            [
                'page_title' => 'Page 2',
                'offered_on' => '2026-12-03',
                'included_who' => 'Included 2',
                'minutes' => 7,
                'private' => false,
                'tradition' => 'mahayana',
                'words' => 'Notes for words on record 2.'
            ]
        );
        \App\Models\MettaPage::query()->updateOrCreate(
            ['page_title' => 'Page 3'],
            [
                'page_title' => 'Page 3',
                'offered_on' => '2026-12-04',
                'included_who' => 'Included 3',
                'minutes' => 11,
                'private' => true,
                'tradition' => 'vajrayana',
                'words' => 'Notes for words on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'sitter',
                'place_name' => 'Mettapage Center',
                'reach' => 'desk1@buddhist-prayer-journal.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'teacher',
                'place_name' => 'Mettapage Center',
                'reach' => 'desk2@buddhist-prayer-journal.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'novice',
                'place_name' => 'Mettapage Center',
                'reach' => 'desk3@buddhist-prayer-journal.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Buddhism desk.',
            ]
        );
    }
}
