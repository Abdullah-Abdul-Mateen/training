@extends('layouts.master')
@section('content')

    <div class="container-fluid">
        <div class="row mt-2">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <div class="card-title">Add Employee</div>
                </div>
                <div class="card-body">
                    <form action="{{ route('employees.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="company_id">Company</label>
                            <select class="form-control" id="company_id" name="company_id" required>
                                <option value="">Select Company</option>
                                
                                @foreach ($companies as $company)
                                    <option value="{{ $company->id }}">{{ $company->name }}</option>
                                @endforeach
                                 
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="first_name">First Name</label>
                            <input type="text" class="form-control" id="first_name" name="first_name" required>
                        </div>
                        <div class="form-group">
                            <label for="last_name">Last Name</label>
                            <input type="text" class="form-control" id="last_name" name="last_name" required>
                        </div>

                        @foreach ($roles as $role)
                            <div class="form-group mt-2">
                                <input type="checkbox" name="roles[]" value="{{ $role->id }}">
                                <label>{{ $role->name }}</label>
                            </div>
                        @endforeach

                        <button type="submit" class="btn btn-primary btn-sm mt-2">Add Employee</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
