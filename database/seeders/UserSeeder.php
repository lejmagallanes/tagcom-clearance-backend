<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@tagcom.com',
            'password' => bcrypt('@magMa1234'),
            'created_at' => \Carbon\Carbon::now(),
            'updated_at' =>  \Carbon\Carbon::now(),
        ]);


        User::factory()->create([
            'name' => 'Diane Muring',
            'email' => 'diane@magma.co',
            'password' => bcrypt('@MagM@123!'),
            'created_at' => \Carbon\Carbon::now(),
            'updated_at' =>  \Carbon\Carbon::now(),
        ]);

        
    }
}
