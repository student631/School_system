@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Subject</h2>
    <form action="{{ route('subjects.update', $subject->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group mb-2">
            <label>Subject Name</label>
            <input type="text" name="name" value="{{ $subject->name }}" class="form-control" required>
        </div>
        <div class="form-group mb-2">
            <label>Select Class</label>
            <select name="class_id" class="form-control" required>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" {{ $subject->class_id == $class->id ? 'selected' : '' }}>
                        {{ $class->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
