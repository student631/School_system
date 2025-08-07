@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Class</h2>
    <form action="{{ route('classes.update', $class->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group mb-2">
            <label>Class Name</label>
            <input type="text" name="name" value="{{ $class->name }}" class="form-control" required>
        </div>
        <button class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
