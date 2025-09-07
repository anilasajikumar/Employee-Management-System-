<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Department;


class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'employeeCount' => Employee::count(),
            'departmentCount' => Department::count(),
        ]);
    }
}
