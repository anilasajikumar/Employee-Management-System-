<?php

namespace App\Exports;

use App\Models\Employee;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class EmployeesExport implements FromCollection, WithHeadings
{
    protected $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $q = Employee::query()->with('department');

        if (!empty($this->filters['department_id'])) {
            $q->where('department_id', $this->filters['department_id']);
        }
        if (!empty($this->filters['search'])) {
            $search = $this->filters['search'];
            $q->where(function($sub) use ($search) {
                $sub->where('name','like',"%{$search}%")
                    ->orWhere('email','like',"%{$search}%");
            });
        }

        return $q->get()->map(function($e) {
            return [
                'id' => $e->id,
                'name' => $e->name,
                'email' => $e->email,
                'department' => $e->department?->name,
                'salary' => $e->salary,
                'joining_date' => $e->joining_date?->format('Y-m-d'),
            ];
        });
    }

    public function headings(): array
    {
        return ['id','name','email','department','salary','joining_date'];
    }
}
