@extends('layouts.app')

@section('title', 'Edit employee')

@section('content')
    <h2>Edit employee</h2>
    <form action="{{ route('employees.update', $employee) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('employees._form', ['submitLabel' => 'Save changes'])
    </form>
    <p><a href="{{ route('employees.show', $employee) }}">Cancel</a></p>
@endsection
