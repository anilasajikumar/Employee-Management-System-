<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:employees,email'],
            'department_id' => ['required', 'exists:departments,id'],
            'salary' => ['required', 'numeric', 'gt:0'],
            'joining_date' => ['required', 'date'],
        ];
    }
}
