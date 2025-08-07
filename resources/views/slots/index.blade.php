@extends('layouts.app')

@section('content')
<div class="container">
    <h2>All Slots</h2>
    <a href="{{ route('slots.create') }}" class="btn btn-primary mb-3">Add Slot</a>
    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <th>Teacher</th>
            <th>Subject</th>
            <th>Class</th>
            <th>Day</th>
            <th>Start Time</th>
            <th>End Time</th>
            <th>Actions</th>
        </tr>
        @foreach($slots as $slot)
        <tr>
            <td>{{ $slot->id }}</td>
            <td>{{ $slot->teacher->name }}</td>
            <td>{{ $slot->subject->name }}</td>
            <td>{{ $slot->class->name }}</td>
            <td>{{ $slot->day }}</td>
            <td>{{ $slot->start_time }}</td>
            <td>{{ $slot->end_time }}</td>
            <td>
                <a href="{{ route('slots.edit', $slot->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('slots.destroy', $slot->id) }}" method="POST" style="display:inline;">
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
