<?php

namespace Database\Seeders;

use App\Models\LokasiToko;
use App\Models\Role;
use App\Models\User;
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
            'nama_toko' => '(seeded) Toko Surya Jaya',
            'latitude'  => -7.264312,
            'longitude' => 112.776187,
            'accuracy'  => 102,
        ]);

        LokasiToko::create([
            'nama_toko' => '(seeded) Toko Makmur Sentosa',
            'latitude'  => -7.264062,
            'longitude' => 112.684938,
            'accuracy'  => 130,
        ]);

        $users = [
            [
                'name' => 'Jeffery Budy',
                'email' => 'sales@example.com',
                'password' => password_hash('11223344', PASSWORD_DEFAULT),
                'id_role' => 5
            ]
        ];
        foreach ($users as $user) {
            User::factory()->create([
                'name' => $user['name'],
                'email' => $user['email'],
                'password' => $user['password'],
                'id_role' => $user['id_role']
            ]);
        }
    }
}
