@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Departments</h1>
    <a href="{{ route('admin.departments.create') }}" class="btn btn-primary mb-2">+ Add Department</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Name</th>
                <th width="200px">Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse($departments as $dept)
            <tr>
                <td>{{ $dept->name }}</td>
                <td>
                    <a href="{{ route('admin.departments.edit', $dept) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('admin.departments.destroy', $dept) }}" method="POST" style="display:inline-block">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this department?')">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="2">No departments found.</td></tr>
        @endforelse
        </tbody>
    </table>

    {{ $departments->links() }}
</div>
@endsection
