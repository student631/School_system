@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Add Subject</h2>
    <form action="{{ route('subjects.store') }}" method="POST">
        @csrf
        <div class="form-group mb-2">
            <label>Subject Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="form-group mb-2">
            <label>Select Class</label>
            <select name="class_id" class="form-control" required>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-success">Save</button>
    </form>
</div>
@endsection
