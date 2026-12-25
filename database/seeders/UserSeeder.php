<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Gading',
            'email' => 'gading@gmail.com',
            'password' => 'password',
        ]);

        User::factory()->create([
            'name' => 'Rafli',
            'email' => 'rafli@gmail.com',
            'password' => 'password',
        ]);

        User::factory()->create([
            'name' => 'Sendy',
            'email' => 'sendysetyawan0910@gmail.com',
            'password' => 'password',
        ]);
    }
}
