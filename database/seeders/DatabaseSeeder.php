<?php

namespace Database\Seeders;

use App\Models\LokasiToko;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        LokasiToko::create([
            'nama_toko' => 'Toko Surya Jaya',
            'latitude'  => -7.264312,
            'longitude' => 112.776187,
            'accuracy'  => 50,
        ]);

        LokasiToko::create([
            'nama_toko' => 'Toko Makmur Sentosa',
            'latitude'  => -7.264062,
            'longitude' => 112.684938,
            'accuracy'  => 65,
        ]);
    }
}
