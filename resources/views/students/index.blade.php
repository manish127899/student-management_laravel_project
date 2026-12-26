@extends('layouts.app')

@section('title', 'Students')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Student List</h4>
    <div>
        <a href="{{ route('students.export', request()->query()) }}" class="btn btn-success">Export CSV</a>
        <a href="{{ route('students.trash') }}" class="btn btn-outline-danger">Trash</a>
        <a href="{{ route('students.create') }}" class="btn btn-primary">Add Student</a>
    </div>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text" name="name" value="{{ request('name') }}" class="form-control" placeholder="Search by name">
    </div>

    @foreach (['class' => \App\Models\Student::CLASSES, 'section' => \App\Models\Student::SECTIONS, 'status' => \App\Models\Student::STATUSES] as $field => $options)
        <div class="col-md-2">
            <select name="{{ $field }}" class="form-select">
                <option value="">All {{ $field }}</option>
                @foreach ($options as $option)
                    <option @selected(request($field) == $option)>{{ $option }}</option>
                @endforeach
            </select>
        </div>
    @endforeach

    <div class="col-md-2">
        <button class="btn btn-dark">Search</button>
        <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<div class="table-responsive">
    <table class="table table-bordered table-hover bg-white">
        <thead>
            <tr>
                <th>Adm. No</th>
                <th>Name</th>
                <th>Class</th>
                <th>Guardian Contact</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($students as $student)
                <tr>
                    <td>{{ $student->admission_number }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->class }} - {{ $student->section }}</td>
                    <td>{{ $student->guardian_contact }}</td>
                    <td>{{ $student->status }}</td>
                    <td>
                        <a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('students.destroy', $student) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Delete this student?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No students found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $students->links() }}
@endsection