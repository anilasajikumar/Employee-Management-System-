@extends('layouts.app')

@section('content')
<div class="container">

    <h1 class="mb-4">Admin Dashboard</h1>

    {{-- Success / Error flash messages --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Quick Stats --}}
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h4>Total Employees</h4>
                    <p class="display-6">{{ $employeeCount }}</p>
                    <a href="{{ route('admin.employees.index') }}" class="btn btn-primary btn-sm">
                        View Employees
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h4>Total Departments</h4>
                    <p class="display-6">{{ $departmentCount }}</p>
                    <a href="{{ route('admin.departments.index') }}" class="btn btn-primary btn-sm">
                        View Departments
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Navigation --}}
    <div class="row">
        <div class="col-md-6 mb-3">
            <a href="{{ route('admin.employees.index') }}" class="btn btn-outline-dark w-100">
                👨‍💼 Manage Employees
            </a>
        </div>

        <div class="col-md-6 mb-3">
            <a href="{{ route('admin.departments.index') }}" class="btn btn-outline-dark w-100">
                🏢 Manage Departments
            </a>
        </div>
    </div>

</div>
@endsection
