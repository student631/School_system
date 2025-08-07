@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Add Slot</h2>
    <form action="{{ route('slots.store') }}" method="POST">
        @csrf
        <div class="form-group mb-2">
            <label>Select Teacher</label>
            <select name="teacher_id" class="form-control" required>
                @foreach($teachers as $teacher)
                    <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group mb-2">
            <label>Select Subject</label>
            <select name="subject_id" class="form-control" required>
                @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group mb-2">
            <label>Select Class</label>
            <select name="class_id" class="form-control" required>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group mb-2">
            <label>Day</label>
            <input type="text" name="day" class="form-control" required>
        </div>
        <div class="form-group mb-2">
            <label>Start Time</label>
            <input type="time" name="start_time" class="form-control" required>
        </div>
        <div class="form-group mb-2">
            <label>End Time</label>
            <input type="time" name="end_time" class="form-control" required>
        </div>
        <button class="btn btn-success">Save</button>
    </form>
</div>
@endsection
