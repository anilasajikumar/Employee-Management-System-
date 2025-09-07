@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Department</h1>

    <form action="{{ route('admin.departments.update', $department) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label for="name">Department Name</label>
            <input type="text" name="name" id="name" value="{{ old('name', $department->name) }}" class="form-control">
            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.departments.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
