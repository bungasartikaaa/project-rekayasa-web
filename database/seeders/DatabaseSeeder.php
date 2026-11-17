<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Project;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * *Seed the application's database.
     */

    public function run(): void{
        User::factory(10)->create();

        User::updateOrCreate([
            'name' => 'Bunga',
            'email' => 'bungas1997@gmail.com',
        ], [
            'password' => bcrypt('12345678'),
        ]);

        User::factory(10)->create();

    }
}