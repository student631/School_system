<!-- resources/views/enrollments/index.blade.php -->

@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Enrollments</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('enrollments.create') }}" class="btn btn-primary mb-3">Add Enrollment</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Student</th>
                <th>Class</th>
                <th>Subject</th>
                <th>Slot</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($enrollments as $enrollment)
                <tr>
                    <td>{{ $enrollment->student->name ?? 'N/A' }}</td>
                    <td>{{ $enrollment->class->name ?? 'N/A' }}</td>
                    <td>{{ $enrollment->subject->name ?? 'N/A' }}</td>
                    <td>{{ $enrollment->slot->day ?? '' }} {{ $enrollment->slot->timing ?? '' }}</td>
                    <td>
                        <a href="{{ route('enrollments.edit', $enrollment) }}" class="btn btn-sm btn-warning">Edit</a>

                        <form action="{{ route('enrollments.destroy', $enrollment) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
