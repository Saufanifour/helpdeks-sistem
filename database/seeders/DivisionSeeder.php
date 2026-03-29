<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Division;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DivisionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // it
        Division::create(['name' => 'IT Support', 'department_id' => 1]);
        Division::create(['name' => 'Software Development', 'department_id' => 1]);
        Division::create(['name' => 'Kepala IT', 'department_id' => 1]);

        // hrd
        Division::create(['name' => 'Recruitment', 'department_id' => 2]);
        Division::create(['name' => 'Training & Development', 'department_id' => 2]);


        // Finance & Accounting
        Division::create(['name' => 'Accounting', 'department_id' => 3]);
        Division::create(['name' => 'Tax', 'department_id' => 3]);
        Division::create(['name' => 'Internal Audit', 'department_id' => 3]);

        // Sales
        Division::create(['name' => 'Marketing & sales', 'department_id' => 4]);
        Division::create(['name' => 'Digital Marketing', 'department_id' => 4]);

        // RND
        Division::create(['name' => 'Production & development', 'department_id' => 5]);

        // QA
        Division::create(['name' => 'Quality Regulatroy', 'department_id' => 6]);

        // Production
        Division::create(['name' => 'Production & development', 'department_id' => 7]);

        // Procurement Gener
        Division::create(['name' => 'Supply Chain', 'department_id' => 8]);

        // Warehose & Logis
        Division::create(['name' => 'Supply Chain', 'department_id' => 9]);

        // ENgineer
        Division::create(['name' => 'Teknisi', 'department_id' => 10]);
    }
}
