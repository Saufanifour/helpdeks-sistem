<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\App;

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
        User::create(['name' => 'admin', 'email' => 'admin@gmail.com', 'status' => 'active', 'role' => 'admin', 'division_id' => 3,'department_id' => 1, 'password' => 'adevadmin']);
       
    }
}
