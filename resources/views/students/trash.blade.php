@extends('layouts.app')

@section('title', 'Trash')

@section('content')
<h4 class="mb-3">Deleted Students</h4>

<table class="table table-bordered bg-white">
    <tr><th>Adm. No</th><th>Name</th><th>Deleted On</th><th>Action</th></tr>
    @forelse ($students as $student)
        <tr>
            <td>{{ $student->admission_number }}</td>
            <td>{{ $student->name }}</td>
            <td>{{ $student->deleted_at->format('d M Y') }}</td>
            <td>
                <form method="POST" action="{{ route('students.restore', $student->id) }}">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-sm btn-success">Restore</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="4" class="text-center">Trash is empty.</td></tr>
    @endforelse
</table>

{{ $students->links() }}
<a href="{{ route('students.index') }}" class="btn btn-secondary">Back</a>
@endsection