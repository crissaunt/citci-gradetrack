<?php

namespace Database\Seeders;

use App\Models\College;
use Illuminate\Database\Seeder;

class CollegeSeeder extends Seeder
{
    public function run(): void
    {
        $colleges = [
            [
                'code' => 'CITE',
                'name' => 'College of Information Technology and Engineering',
                'description' => 'Academic unit delivering computing, information technology, and software engineering programs.',
                'is_active' => true,
            ],
            [
                'code' => 'CHMT',
                'name' => 'College of Hospitality Management and Tourism',
                'description' => 'Academic unit focusing on culinary arts, hospitality operations, and tourism services.',
                'is_active' => true,
            ],
            [
                'code' => 'CBA',
                'name' => 'College of Business and Accountancy',
                'description' => 'Academic unit delivering accounting, business administration, and entrepreneurship programs.',
                'is_active' => true,
            ],
        ];

        foreach ($colleges as $col) {
            College::firstOrCreate(['code' => $col['code']], $col);
        }
    }
}
