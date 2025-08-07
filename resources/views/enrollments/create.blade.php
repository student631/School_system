@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Add Enrollment</h2>

    <form id="enrollmentForm">
        @csrf

        <div class="form-group mb-2">
            <label for="student_id">Student</label>
            <select name="student_id" id="student_id" class="form-control" required>
                <option value="">-- Select Student --</option>
                @foreach($students as $student)
                    <option value="{{ $student->id }}">{{ $student->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group mb-2">
            <label for="class_id">Class</label>
            <select name="class_id" id="class_id" class="form-control" required>
                <option value="">-- Select Class --</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group mb-2">
            <label for="subject_id">Subject</label>
            <select name="subject_id" id="subject_id" class="form-control" required>
                <option value="">-- Select Subject --</option>
                @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group mb-2">
            <label for="slot_id">Slot</label>
            <select name="slot_id" id="slot_id" class="form-control" required>
                <option value="">-- Select Slot --</option>
                @foreach($slots as $slot)
                    <option value="{{ $slot->id }}">{{ $slot->day }} - {{ $slot->timing }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-success">Add Enrollment</button>
    </form>

    <div id="message" class="mt-3"></div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // ✅ CSRF token setup
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $('#enrollmentForm').on('submit', function(e) {
        e.preventDefault();

        $.ajax({
            url: "{{ route('enrollments.store') }}",
            method: "POST",
            data: $(this).serialize(),
            success: function(response) {
                $('#message').html('<div class="alert alert-success">' + response.message + '</div>');
                $('#enrollmentForm')[0].reset();
            },
            error: function(xhr) {
                let errors = xhr.responseJSON.errors;
                let message = '<div class="alert alert-danger"><ul>';
                $.each(errors, function(key, value) {
                    message += '<li>' + value[0] + '</li>';
                });
                message += '</ul></div>';
                $('#message').html(message);
            }
        });
    });
</script>
@endsection
