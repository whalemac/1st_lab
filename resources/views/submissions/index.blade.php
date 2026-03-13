@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Submission Records</h2>
    <a href="{{ route('submissions.create') }}" class="btn btn-success mb-3">Create New Submission</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Student Name</th>
                <th>Assignment Title</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($submissions as $submission)
            <tr>
                <td>{{ $submission->id }}</td>
                <td>{{ $submission->student_name }}</td>
                <td>{{ $submission->assignment_title }}</td>
                <td>{{ $submission->status }}</td>
                <td>
                    <a href="{{ route('submissions.edit', $submission->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('submissions.destroy', $submission->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this record?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
