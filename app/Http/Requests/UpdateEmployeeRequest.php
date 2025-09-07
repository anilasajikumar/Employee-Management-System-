<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $employeeId = $this->route('employee')?->id ?? $this->route('id');
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('employees','email')->ignore($employeeId)],
            'department_id' => ['required', 'exists:departments,id'],
            'salary' => ['required', 'numeric', 'gt:0'],
            'joining_date' => ['required', 'date'],
        ];
    }
}
