@extends('layouts.app')

@section('content')
<h2>Add New Student</h2>

<form method="POST" action="{{ route('students.store') }}">
    @csrf
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Student ID</label>
        <input type="text" name="student_id" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Course</label>
        <input type="text" name="course" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Year/Section</label>
        <input type="text" name="year_section" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Email (optional)</label>
        <input type="email" name="email" class="form-control">
    </div>
    <button type="submit" class="btn btn-primary">Save Student</button>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Back</a>
</form>
@endsection
