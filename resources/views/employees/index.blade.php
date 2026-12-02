@extends('layouts.app')

@section('title', 'Employees')

@section('content')
    <h2>Employees</h2>
    <p><a href="{{ route('employees.create') }}">Register employee</a></p>

    <form action="{{ route('employees.index') }}" method="GET">
        <label for="search">Search name, phone, email or department</label>
        <input id="search" type="search" name="search" value="{{ $search }}">
        <button type="submit">Search</button>
        @if ($search !== '')
            <a href="{{ route('employees.index') }}">Clear</a>
        @endif
    </form>

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Phone</th>
                <th>Age</th>
                <th>Date of birth</th>
                <th>Department</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($employees as $employee)
                <tr>
                    <td>{{ $employee->name }}</td>
                    <td>{{ $employee->phone }}</td>
                    <td>{{ $employee->dob->age }}</td>
                    <td>{{ $employee->dob->format('Y-m-d') }}</td>
                    <td>{{ $employee->department->name }}</td>
                    <td>
                        <a href="{{ route('employees.show', $employee) }}">View</a>
                        <a href="{{ route('employees.edit', $employee) }}">Edit</a>
                        <form action="{{ route('employees.destroy', $employee) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No employees found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $employees->links() }}
@endsection
