@extends('layouts.app')

@section('title', $department->name)

@section('content')
    <h2>{{ $department->name }}</h2>
    <p><a href="{{ route('departments.edit', $department) }}">Edit department</a></p>
    <p><a href="{{ route('departments.index') }}">Back to departments</a></p>
@endsection
