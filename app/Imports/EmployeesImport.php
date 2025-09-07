<?php

namespace App\Imports;

use App\Models\Employee;
use App\Models\Department;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Illuminate\Validation\Rule;

class EmployeesImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use SkipsFailures;

    public function model(array $row)
    {
        // Find or create department by name
        $departmentName = $row['department'] ?? null;
        if (!$departmentName) {
            return null;
        }
        $department = Department::firstOrCreate(['name' => $departmentName]);

        return new Employee([
            'name' => $row['name'] ?? null,
            'email' => $row['email'] ?? null,
            'department_id' => $department->id,
            'salary' => $row['salary'] ?? 0,
            'joining_date' => $row['joining_date'] ?? now()->toDateString(),
        ]);
    }

    public function rules(): array
    {
        return [
            '*.name' => ['required', 'string', 'max:255'],
            '*.email' => ['required', 'email', Rule::unique('employees','email')],
            '*.department' => ['required', 'string'],
            '*.salary' => ['required', 'numeric', 'gt:0'],
            '*.joining_date' => ['required', 'date'],
        ];
    }
}
