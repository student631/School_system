@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Slot</h2>
    <form action="{{ route('slots.update', $slot->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group mb-2">
            <label>Select Teacher</label>
            <select name="teacher_id" class="form-control" required>
                @foreach($teachers as $teacher)
                    <option value="{{ $teacher->id }}" {{ $slot->teacher_id == $teacher->id ? 'selected' : '' }}>
                        {{ $teacher->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group mb-2">
            <label>Select Subject</label>
            <select name="subject_id" class="form-control" required>
                @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}" {{ $slot->subject_id == $subject->id ? 'selected' : '' }}>
                        {{ $subject->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group mb-2">
            <label>Select Class</label>
            <select name="class_id" class="form-control" required>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" {{ $slot->class_id == $class->id ? 'selected' : '' }}>
                        {{ $class->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group mb-2">
            <label>Day</label>
            <input type="text" name="day" value="{{ $slot->day }}" class="form-control" required>
        </div>

        <div class="form-group mb-2">
            <label>Start Time</label>
            <input type="time" name="start_time" value="{{ $slot->start_time }}" class="form-control" required>
        </div>

        <div class="form-group mb-2">
            <label>End Time</label>
            <input type="time" name="end_time" value="{{ $slot->end_time }}" class="form-control" required>
        </div>

        <button class="btn btn-primary">Update Slot</button>
    </form>
</div>
@endsection
