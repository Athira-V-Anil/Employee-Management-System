@extends('layouts.app')

@section('title', 'Add department')

@section('content')
    <h2>Add department</h2>
    <form action="{{ route('departments.store') }}" method="POST">
        @csrf
        @include('departments._form', ['department' => null, 'submitLabel' => 'Create department'])
    </form>
    <p><a href="{{ route('departments.index') }}">Back to departments</a></p>
@endsection
