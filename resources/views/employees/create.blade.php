@extends('layouts.app')

@section('title', 'Register employee')

@section('content')
    <h2>Register employee</h2>
    @if ($departments->isEmpty())
        <p>Create a department before registering an employee.</p>
        <p><a href="{{ route('departments.create') }}">Add department</a></p>
    @else
        <form action="{{ route('employees.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('employees._form', ['employee' => null, 'submitLabel' => 'Create employee'])
        </form>
    @endif
    <p><a href="{{ route('employees.index') }}">Back to employees</a></p>
@endsection
