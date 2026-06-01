<?php

namespace Database\Seeders;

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
        // User::factory(10)->create();
        $dataNewAdmin = [
            'nik' => '123456',
            'name' =>'Syahrini',
            'jeniskelamin' => 'Perempuan',
            'alamat' => 'Jl. Langensari',
            'notelepon' => '0987654032110',
            'role' => 'Admin',
            'Email' => 'syahrini@gmail.com',
            'Password' => bcrypt('123456')
        ];
        User::create($dataNewAdmin);
    }
}
