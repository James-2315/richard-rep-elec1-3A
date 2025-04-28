@extends('layouts.app')

@section('content')
<h2>Student QR Code</h2>

<p><strong>Name:</strong> {{ $student->name }}</p>
<p><strong>Student ID:</strong> {{ $student->student_id }}</p>
<p><strong>Course:</strong> {{ $student->course }}</p>
<p><strong>Year/Section:</strong> {{ $student->year_section }}</p>
<p><strong>Email:</strong> {{ $student->email }}</p>

<div class="mt-4">
    {!! $qrCode  !!}
</div>

<a href="{{ route('students.index') }}" class="btn btn-primary mt-4">Back to List</a>
@endsection
