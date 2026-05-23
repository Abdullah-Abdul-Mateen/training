@extends('layouts.master')
@section('content')

    <div class="container-fluid">
        <div class="row mt-2">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <div class="card-title">Edit Role</div>
                </div>
                <div class="card-body">
                    <form action="{{ route('roles.update', $role->id) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" class="form-control" value="{{ $role->name }}" id="name" name="name" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm mt-2">Update Role</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
