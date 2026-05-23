@extends('layouts.master')
@section('content')

    <div class="container-fluid">
        <div class="row mt-2">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <div class="card-title">Edit Employee</div>
                </div>
                <div class="card-body">
                    <form action="{{ route('employees.update', $employee->id) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="company_id">Company</label>
                            <select class="form-control" id="company_id" name="company_id" required>
                                <option value="">Select Company</option>
                                
                                @foreach ($companies as $company)
                                    <option value="{{ $company->id }}" {{ $company->id == $employee->company_id ? 'selected' : '' }}>{{ $company->name }}</option>
                                @endforeach
                                 
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="first_name">First Name</label>
                            <input type="text" class="form-control" id="first_name" name="first_name" value="{{ $employee->first_name }}" required>
                        </div>
                        <div class="form-group">
                            <label for="last_name">Last Name</label>
                            <input type="text" class="form-control" id="last_name" name="last_name" value="{{ $employee->last_name }}" required>
                        </div>

                        @foreach ($roles as $role)
                            <div class="form-group mt-2">
                                <input type="checkbox" name="roles[]" value="{{ $role->id }}" {{ $employee->roles->contains($role->id) ? 'checked' : '' }}>
                                <label>{{ $role->name }}</label>
                            </div>
                        @endforeach
                        
                        <button type="submit" class="btn btn-primary btn-sm mt-2">Update Employee</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
