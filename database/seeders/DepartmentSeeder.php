<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['IT','HR','Finance','Operations','Sales'] as $name) {
            Department::firstOrCreate(['name' => $name]);
        }
    }
}
