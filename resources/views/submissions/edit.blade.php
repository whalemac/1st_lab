@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>Edit Submission</h4>
                </div>
                <div class="card-body">
                    
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('submissions.update', $submission->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label>Student Name</label>
                            <input type="text" name="student_name" class="form-control" value="{{ $submission->student_name }}">
                        </div>

                        <div class="mb-3">
                            <label>Assignment Title</label>
                            <input type="text" name="assignment_title" class="form-control" value="{{ $submission->assignment_title }}">
                        </div>

                        <div class="mb-4">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="pending" {{ $submission->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="submitted" {{ $submission->status == 'submitted' ? 'selected' : '' }}>Submitted</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('submissions.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
