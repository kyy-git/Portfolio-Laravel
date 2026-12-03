<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('projects')->insert([
            [
                'title' => 'SoundBox',
                'description' => 'SoundBox berbasis IOT sederhana untuk penyandang tunanetra yang menyukai hal tentang Dinosaurus',
                'image' => 'project2.jpeg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Database Sederhana',
                'description' => 'Database sederhana dengan Aplikasi MongoDB.',
                'image' => 'project3.png',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Tetris Game',
                'description' => 'Tetris game berbasi python.',
                'image' => 'project4.jpeg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}