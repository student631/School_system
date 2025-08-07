@extends('layouts.app')

@section('content')
<div class="container">
    <h2>All Subjects</h2>
    <a href="{{ route('subjects.create') }}" class="btn btn-primary mb-3">Add Subject</a>
    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <th>Subject Name</th>
            <th>Class</th>
            <th>Actions</th>
        </tr>
        @foreach($subjects as $subject)
        <tr>
            <td>{{ $subject->id }}</td>
            <td>{{ $subject->name }}</td>
            <td>{{ $subject->class->name }}</td>
            <td>
                <a href="{{ route('subjects.edit', $subject->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('subjects.destroy', $subject->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>
@endsection
