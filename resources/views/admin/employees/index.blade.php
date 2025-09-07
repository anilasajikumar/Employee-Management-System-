@extends('layouts.app')

@section('title','Employees')

@section('content')
<div class="bg-white rounded-2xl shadow p-4 md:p-6">
    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-4">
        <form method="GET" action="{{ route('employees.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3 w-full">
            <input type="text" name="search" placeholder="Search name/email" value="{{ request('search') }}"
                   class="rounded-xl border-gray-300">
            <select name="department_id" class="rounded-xl border-gray-300">
                <option value="">All Departments</option>
                @foreach($departments as $d)
                    <option value="{{ $d->id }}" @selected(request('department_id')==$d->id)>{{ $d->name }}</option>
                @endforeach
            </select>
            <div class="flex gap-2">
                <select name="sort" class="rounded-xl border-gray-300 w-full">
                    <option value="">Default Sort</option>
                    <option value="name" @selected(request('sort')=='name')>Name</option>
                    <option value="email" @selected(request('sort')=='email')>Email</option>
                    <option value="salary" @selected(request('sort')=='salary')>Salary</option>
                    <option value="joining_date" @selected(request('sort')=='joining_date')>Joining Date</option>
                </select>
                <select name="dir" class="rounded-xl border-gray-300">
                    <option value="asc" @selected(request('dir')=='asc')>Asc</option>
                    <option value="desc" @selected(request('dir')=='desc')>Desc</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button class="px-4 py-2 rounded-xl bg-blue-600 text-white">Filter</button>
                <a href="{{ route('employees.index') }}" class="px-4 py-2 rounded-xl bg-gray-200">Reset</a>
            </div>
        </form>
        <div class="flex gap-2">
            <a href="{{ route('admin.employees.create') }}"
               class="px-4 py-2 rounded-xl bg-emerald-600 text-white">+ Add Employee</a>
            <form action="{{ route('admin.import') }}" method="POST" enctype="multipart/form-data" class="flex items-center gap-2">
                @csrf
                <input type="file" name="file" class="rounded-xl border-gray-300" required>
                <button class="px-4 py-2 rounded-xl bg-purple-600 text-white">Import</button>
            </form>
            <a href="{{ route('admin.export', request()->only(['department_id','search'])) }}"
               class="px-4 py-2 rounded-xl bg-indigo-600 text-white">Export</a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead>
                <tr class="text-left bg-gray-100">
                    <th class="p-3">ID</th>
                    <th class="p-3">Name</th>
                    <th class="p-3">Email</th>
                    <th class="p-3">Department</th>
                    <th class="p-3">Salary</th>
                    <th class="p-3">Joining Date</th>
                    <th class="p-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $e)
                    <tr class="border-b">
                        <td class="p-3">{{ $e->id }}</td>
                        <td class="p-3">{{ $e->name }}</td>
                        <td class="p-3">{{ $e->email }}</td>
                        <td class="p-3">{{ $e->department?->name }}</td>
                        <td class="p-3">₹{{ number_format($e->salary, 2) }}</td>
                        <td class="p-3">{{ $e->joining_date?->format('Y-m-d') }}</td>
                        <td class="p-3">
                            <a href="{{ route('admin.employees.edit',$e) }}" class="text-blue-600">Edit</a>
                            <form action="{{ route('admin.employees.destroy',$e) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Delete this employee?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600 ml-3">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-3 text-center text-gray-500">No employees found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $employees->links() }}
    </div>
</div>
@endsection
