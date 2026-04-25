<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('admins')->insert([
            'name'     => 'Abrorbek',
            'email'    => 'devqodirov@gmail.com',
            'password' => Hash::make('Abrorbek2007'),
        ]);

        // Default kurslar
        DB::table('courses')->insert([
            ['name' => 'Dasturlash', 'emoji' => '💻', 'description' => 'Python, JS, PHP', 'duration' => '6 oy', 'price' => '800,000'],
            ['name' => 'Dizayn',     'emoji' => '🎨', 'description' => 'Figma, Photoshop', 'duration' => '4 oy', 'price' => '600,000'],
            ['name' => 'Mobile',     'emoji' => '📱', 'description' => 'Flutter, React Native', 'duration' => '6 oy', 'price' => '900,000'],
            ['name' => 'Web',        'emoji' => '🌐', 'description' => 'HTML, CSS, Laravel', 'duration' => '6 oy', 'price' => '700,000'],
        ]);

        // Default jadval
        DB::table('schedules')->insert([
            ['time_slot' => '08:00 - 10:00', 'description' => 'Ertalab'],
            ['time_slot' => '10:00 - 12:00', 'description' => 'Kunduzi'],
            ['time_slot' => '14:00 - 16:00', 'description' => 'Tushdan keyin'],
            ['time_slot' => '16:00 - 18:00', 'description' => 'Kechqurun'],
            ['time_slot' => '18:00 - 20:00', 'description' => 'Kech'],
        ]);
    }
}
