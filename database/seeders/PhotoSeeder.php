<?php

namespace Database\Seeders;

use App\Models\Photo;
use Illuminate\Database\Seeder;

class PhotoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Photo::create([
            'title' => 'Poster Presentasi Proyek 1',
            'image_path' => 'poster_presentasi_1.jpg',
        ]);

        Photo::create([
            'title' => 'Poster Presentasi Proyek 2',
            'image_path' => 'poster_presentasi_2.jpeg',
        ]);

        Photo::create([
            'title' => 'Poster Presentasi Proyek 3',
            'image_path' => 'poster_presentasi_3.jpeg',
        ]);
    }
}
