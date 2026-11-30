<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReferenceDataSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            'English',
            'Mathematics',
            'Science',
            'Filipino',
            'Araling Panlipunan',
            'MAPEH',
            'TLE',
            'EsP',
            'ICT',
        ];

        foreach ($departments as $departmentName) {
            DB::table('department')->insertOrIgnore([
                'department_name' => $departmentName,
            ]);
        }

        // Keep day IDs fixed so re-seeding never breaks existing personnel schedules.
        $days = [
            1 => 'Monday',
            2 => 'Tuesday',
            3 => 'Wednesday',
            4 => 'Thursday',
            5 => 'Friday',
            6 => 'Saturday',
            7 => 'Sunday',
        ];

        foreach ($days as $dayId => $dayName) {
            DB::table('schedule_day')->updateOrInsert(
                ['day_id' => $dayId],
                ['day_name' => $dayName],
            );
        }

        // Provisional shift labels; confirm with the librarian before finalizing schedules.
        // The current schema stores period_name only, without start/end times.
        foreach (['Morning', 'Afternoon', 'Whole Day'] as $periodName) {
            DB::table('schedule_period')->insertOrIgnore([
                'period_name' => $periodName,
            ]);
        }

        $genres = [
            'Fiction',
            'Non-Fiction',
            'Science',
            'Mathematics',
            'History',
            'Literature',
            'Filipino',
            'Reference',
            'Biography',
            'Technology & ICT',
            'Arts & Music',
            'Health & Physical Education',
            'Values & Philosophy',
            'Social Studies',
        ];

        foreach ($genres as $genreName) {
            DB::table('genre')->insertOrIgnore([
                'genre_name' => $genreName,
            ]);
        }
    }
}
