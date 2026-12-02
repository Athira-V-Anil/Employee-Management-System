@extends('layouts.app')

@section('title', 'Edit department')

@section('content')
    <h2>Edit department</h2>
    <form action="{{ route('departments.update', $department) }}" method="POST">
        @csrf
        @method('PUT')
        @include('departments._form', ['submitLabel' => 'Save changes'])
    </form>
    <p><a href="{{ route('departments.index') }}">Back to departments</a></p>
@endsection
