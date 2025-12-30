<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WeekTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('week')->truncate();

        DB::table('week')->insert([
            [
                'id'            => 1,
                'name'          => 'Monday',
                'full_calendar' => 1,
            ],
            [
                'id'            => 2,
                'name'          => 'Tuesday',
                'full_calendar' => 2,
            ],
            [
                'id'            => 3,
                'name'          => 'Wednesday',
                'full_calendar' => 3,
            ],
            [
                'id'            => 4,
                'name'          => 'Thursday',
                'full_calendar' => 4,
            ],
            [
                'id'            => 5,
                'name'          => 'Friday',
                'full_calendar' => 5,
            ],
            [
                'id'            => 6,
                'name'          => 'Saturday',
                'full_calendar' => 6,
            ],
            [
                'id'            => 7,
                'name'          => 'Sunday',
                'full_calendar' => 0,
            ],
        ]);
    }
}
