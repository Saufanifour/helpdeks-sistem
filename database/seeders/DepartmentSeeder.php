<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Department::create(['name' => 'IT']);
        Department::create(['name' => 'HRD']);
        Department::create(['name' => 'Finance & Accounting']);
        Department::create(['name' => 'Sales']);
        Department::create(['name' => 'RND']);
        Department::create(['name' => 'QA']);
        Department::create(['name' => 'Production']);
        Department::create(['name' => 'Procurement Gener']);
        Department::create(['name' => 'warehose & Logis']);
        Department::create(['name' => 'engineer']);
    }
}
