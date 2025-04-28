@extends('layouts.app')

@section('content')
<h2>Students List</h2>

<form method="GET" action="{{ route('students.index') }}" class="mb-3">
    <div class="input-group">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search students...">
        <button class="btn btn-primary" type="submit">Search</button>
    </div>
</form>

<a href="{{ route('students.create') }}" class="btn btn-success mb-3">Add Student</a>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Name</th>
            <th>Student ID</th>
            <th>Course</th>
            <th>Year/Section</th>
            <th>Email</th>
            <th>QR Code</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    @foreach($students as $student)
        <tr>
            <td>{{ $student->name }}</td>
            <td>{{ $student->student_id }}</td>
            <td>{{ $student->course }}</td>
            <td>{{ $student->year_section }}</td>
            <td>{{ $student->email }}</td>
            <td>
                <a href="{{ route('students.show', $student->id) }}" class="btn btn-sm btn-info">View QR</a>
            </td>
            <td>
                <a href="{{ route('students.edit', $student->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('students.destroy', $student->id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit" onclick="return confirm('Are you sure?')" class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
@endsection
