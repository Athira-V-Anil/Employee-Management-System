@extends('layouts.app')

@section('title', $employee->name)

@section('content')
    <h2>{{ $employee->name }}</h2>
    @if ($employee->profile_photo)
        <p><img src="{{ asset('storage/'.$employee->profile_photo) }}" alt="Profile photo for {{ $employee->name }}" width="120"></p>
    @endif
    <dl>
        <dt>Email</dt>
        <dd>{{ $employee->email }}</dd>
        <dt>Phone</dt>
        <dd>{{ $employee->phone }}</dd>
        <dt>Date of birth</dt>
        <dd>{{ $employee->dob->format('Y-m-d') }}</dd>
        <dt>Age</dt>
        <dd>{{ $employee->dob->age }}</dd>
        <dt>Gender</dt>
        <dd>{{ $employee->gender }}</dd>
        <dt>Address</dt>
        <dd>{{ $employee->address }}</dd>
        <dt>Department</dt>
        <dd>{{ $employee->department->name }}</dd>
    </dl>
    <p><a href="{{ route('employees.edit', $employee) }}">Edit employee</a></p>
    <p><a href="{{ route('employees.index') }}">Back to employees</a></p>
@endsection
