<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Role::create(["name"=> "admin"]);
        Role::create(["name"=> "lecturer"]);
        role::create(["name"=> "student"]);
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Admin User',
            'email'=> 'admin@example.com',
            'password'=> bcrypt('password'),

        ])->assignRole('admin');


        User::factory()->create([
            'name' => 'Student User',
            'email'=> 'student@example.com',
            'password'=> bcrypt('password'),

        ])->assignRole('student');



        User::factory()->create([
            'name' => ' Lecturer User',
            'email'=> 'lecturer@example.com',
            'password'=> bcrypt('password'),

        ])->assignRole('lecturer');
    }
}
