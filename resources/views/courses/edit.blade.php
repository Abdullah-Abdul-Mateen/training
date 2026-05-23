@extends('layouts.master')
@section('content')

    <div class="container-fluid">
        <div class="row mt-2">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <div class="card-title">Edit Course</div>
                </div>
                <div class="card-body">
                    <form action="{{ route('courses.update', $course->id) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" class="form-control" value="{{ $course->name }}" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="duration">Duration</label>
                            <input type="text" class="form-control" value="{{ $course->duration }}" id="duration" name="duration" required>
                        </div>
                        <div class="form-group">
                            <label for="fee">Fee</label>
                            <input type="number" step="0.01" class="form-control" value="{{ $course->fee }}" id="fee" name="fee" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm mt-2">Update Course</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
