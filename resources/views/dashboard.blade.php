@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h4 class="mb-3">Dashboard</h4>

<div class="row g-3 mb-4">
    <div class="col">
        <div class="card card-body text-center">
            <h3>{{ $total }}</h3>
            Total Students
        </div>
    </div>
    @foreach ($statusCounts as $status => $count)
        <div class="col">
            <div class="card card-body text-center">
                <h3>{{ $count }}</h3>
                {{ $status }}
            </div>
        </div>
    @endforeach
</div>

<table class="table table-bordered bg-white">
    <tr><th>Class</th><th>Students</th></tr>
    @foreach ($classCounts as $row)
        <tr><td>{{ $row->class }}</td><td>{{ $row->total }}</td></tr>
    @endforeach
</table>
@endsection