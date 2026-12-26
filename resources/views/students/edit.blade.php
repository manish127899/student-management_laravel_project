@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
    <h4 class="mb-3">Edit Student</h4>

    <form action="{{ route('students.update', $student) }}" method="POST" class="card card-body" enctype="multipart/form-data">
        @method('PUT')
        @include('students._form')
    </form>
@endsection