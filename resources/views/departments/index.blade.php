@extends('layouts.app')

@section('title', 'Departments')

@section('content')
    <h2>Departments</h2>
    <p><a href="{{ route('departments.create') }}">Add department</a></p>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Employees</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($departments as $department)
                <tr>
                    <td>{{ $department->name }}</td>
                    <td>{{ $department->employees_count }}</td>
                    <td>
                        <a href="{{ route('departments.show', $department) }}">View</a>
                        <a href="{{ route('departments.edit', $department) }}">Edit</a>
                        <form action="{{ route('departments.destroy', $department) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">No departments yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $departments->links() }}
@endsection
