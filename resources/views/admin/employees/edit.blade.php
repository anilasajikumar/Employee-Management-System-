@extends('layouts.app')
@section('title','Edit Employee')
@section('content')
<div class="bg-white rounded-2xl shadow p-6 max-w-2xl">
    <form action="{{ route('employees.update', $employee) }}" method="POST" class="grid gap-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block mb-1">Name</label>
            <input name="name" value="{{ old('name',$employee->name) }}" class="w-full rounded-xl border-gray-300">
            @error('name') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
        </div>
        <div>
            <label class="block mb-1">Email</label>
            <input name="email" value="{{ old('email',$employee->email) }}" class="w-full rounded-xl border-gray-300">
            @error('email') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
        </div>
        <div>
            <label class="block mb-1">Department</label>
            <select name="department_id" class="w-full rounded-xl border-gray-300">
                @foreach($departments as $d)
                    <option value="{{ $d->id }}" @selected(old('department_id',$employee->department_id)==$d->id)>{{ $d->name }}</option>
                @endforeach
            </select>
            @error('department_id') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
        </div>
        <div>
            <label class="block mb-1">Salary</label>
            <input name="salary" type="number" step="0.01" value="{{ old('salary',$employee->salary) }}" class="w-full rounded-xl border-gray-300">
            @error('salary') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
        </div>
        <div>
            <label class="block mb-1">Joining Date</label>
            <input name="joining_date" type="date" value="{{ old('joining_date', optional($employee->joining_date)->format('Y-m-d')) }}" class="w-full rounded-xl border-gray-300">
            @error('joining_date') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
        </div>
        <div class="flex gap-2">
            <button class="px-4 py-2 rounded-xl bg-blue-600 text-white">Update</button>
            <a href="{{ route('employees.index') }}" class="px-4 py-2 rounded-xl bg-gray-200">Cancel</a>
        </div>
    </form>
</div>
@endsection
