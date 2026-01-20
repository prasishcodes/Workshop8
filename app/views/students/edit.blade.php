@extends('layouts.master')

@section('content')
    <h1>Edit Student</h1>
    
    <form method="POST" action="?page=update&id={{ $student['id'] }}">
        <label>Name:</label>
        <input type="text" name="name" value="{{ $student['name'] }}" required>

        <label>Email:</label>
        <input type="email" name="email" value="{{ $student['email'] }}" required>

        <label>Course:</label>
        <input type="text" name="course" value="{{ $student['course'] }}" required>

        <button type="submit">Update Student</button>
        <a href="?page=index">Cancel</a>
    </form>
@endsection