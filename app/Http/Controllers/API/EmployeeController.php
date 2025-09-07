<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Http\Resources\EmployeeResource;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $q = Employee::with('department');

        if ($s = $request->query('search')) {
            $q->where(function($sub) use ($s){
                $sub->where('name','like',"%{$s}%")->orWhere('email','like',"%{$s}%");
            });
        }
        if ($dept = $request->query('department_id')) {
            $q->where('department_id', $dept);
        }
        if ($sort = $request->query('sort')) {
            $dir = $request->query('dir','asc');
            $q->orderBy($sort, $dir === 'desc' ? 'desc' : 'asc');
        }

        return EmployeeResource::collection($q->paginate(10));
    }

    public function store(StoreEmployeeRequest $request)
    {
        $employee = Employee::create($request->validated());
        return new EmployeeResource($employee);
    }

    public function show(Employee $employee)
    {
        $employee->load('department');
        return new EmployeeResource($employee);
    }

    public function update(UpdateEmployeeRequest $request, Employee $employee)
    {
        $employee->update($request->validated());
        return new EmployeeResource($employee);
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();
        return response()->json(['message' => 'Employee deleted']);
    }
}
