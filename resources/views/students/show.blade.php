@extends('layouts.app')

@section('title', $student->name)

@section('content')
    <h4 class="mb-3">Student Details</h4>

    @if ($student->photo)
        <img src="{{ asset('storage/' . $student->photo) }}" width="120" class="img-thumbnail mb-3">
    @endif

    <table class="table table-bordered bg-white">
        <tr><th width="30%">Admission Number</th><td>{{ $student->admission_number }}</td></tr>
        <tr><th>Name</th><td>{{ $student->name }}</td></tr>
        <tr><th>Class / Section</th><td>{{ $student->class }} - {{ $student->section }}</td></tr>
        <tr><th>Date of Birth</th><td>{{ $student->date_of_birth->format('d M Y') }}</td></tr>
        <tr><th>Guardian Name</th><td>{{ $student->guardian_name ?? '-' }}</td></tr>
        <tr><th>Guardian Contact</th><td>{{ $student->guardian_contact }}</td></tr>
        <tr><th>Status</th><td>{{ $student->status }}</td></tr>
    </table>

    <div class="d-print-none">
        <a href="{{ route('students.edit', $student) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">Back</a>
        <button onclick="window.print()" class="btn btn-dark">Print</button>
    </div>
@endsection