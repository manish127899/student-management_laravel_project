@extends('layouts.app')

@section('title', 'Add Student')

@section('content')
    <h4 class="mb-3">Add Student</h4>

    <form action="{{ route('students.store') }}" method="POST" class="card card-body" enctype="multipart/form-data">
        @include('students._form')
    </form>
@endsection