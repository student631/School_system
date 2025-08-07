<!-- resources/views/enrollments/edit.blade.php -->

@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Enrollment</h2>

    <form action="{{ route('enrollments.update', $enrollment) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group mb-2">
            <label>Student</label>
            <select name="student_id" class="form-control" required>
                <option value="">-- Select Student --</option>
                @foreach($students as $student)
                    <option value="{{ $student->id }}" {{ $enrollment->student_id == $student->id ? 'selected' : '' }}>
                        {{ $student->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group mb-2">
            <label>Class</label>
            <select name="class_id" class="form-control" required>
                <option value="">-- Select Class --</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" {{ $enrollment->class_id == $class->id ? 'selected' : '' }}>
                        {{ $class->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group mb-2">
            <label>Subject</label>
            <select name="subject_id" class="form-control" required>
                <option value="">-- Select Subject --</option>
                @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}" {{ $enrollment->subject_id == $subject->id ? 'selected' : '' }}>
                        {{ $subject->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group mb-2">
            <label>Slot</label>
            <select name="slot_id" class="form-control" required>
                <option value="">-- Select Slot --</option>
                @foreach($slots as $slot)
                    <option value="{{ $slot->id }}" {{ $enrollment->slot_id == $slot->id ? 'selected' : '' }}>
                        {{ $slot->day }} - {{ $slot->timing }}
                    </option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-success mt-2">Update Enrollment</button>
    </form>
</div>
@endsection
