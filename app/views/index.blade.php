@extends('layouts.master')

@section('content')
    <h1>Student List</h1>
    <a href="?page=create" class="btn btn-add">Add New Student</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($students as $student)
                <tr>
                    <td>{{ $student['id'] }}</td>
                    <td>{{ $student['name'] }}</td>
                    <td>{{ $student['email'] }}</td>
                    <td>{{ $student['course'] }}</td>
                    <td>
                        <a href="?page=edit&id={{ $student['id'] }}" class="btn btn-edit">Edit</a>
                        <a href="?page=delete&id={{ $student['id'] }}" 
                           class="btn btn-delete"
                           onclick="return confirm('Are you sure you want to delete this student?')">Delete</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">No students found.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection