@extends('layouts.master')
@section('content')

    <div class="container-fluid">
        <div class="row mt-2">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <div class="card-title">Edit Student</div>
                </div>
                <div class="card-body">
                    <form action="{{ route('students.update', $student->id) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" class="form-control" value="{{ $student->name }}" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="age">Age</label>
                            <input type="number" class="form-control" value="{{ $student->age }}" id="age" name="age" required>
                        </div>
                        <div class="form-group">
                            <label for="roll_no">Roll No</label>
                            <input type="number" class="form-control" value="{{ $student->roll_no }}" id="roll_no" name="roll_no" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone</label>
                            <input type="text" class="form-control" value="{{ $student->phone_no }}" id="phone" name="phone_no" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm mt-2">Update Student</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection