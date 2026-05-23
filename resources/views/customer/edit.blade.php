@extends('layouts.master')
@section('content')

    <div class="container-fluid">
        <div class="row mt-2">
            <form action="{{ route('customers.update', $customer->id) }}" method="POST">
                @csrf
                <div class="card card-outline card-primary">
                    <div class="card-header">
                        <div class="card-title">Customer Info</div>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ $customer->name }}" required>
                        </div>
                        <div class="form-group">
                            <label for="age">Age</label>
                            <input type="number" class="form-control" id="age" name="age" value="{{ $customer->age }}" required>
                        </div>
                    </div>
                </div>
                <div class="card card-outline card-success mt-2">
                    <div class="card-header">
                        <div class="card-title">Customer Passport</div>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="number">Number</label>
                            <input type="text" class="form-control" id="number" name="number" value="{{ $customer->passport->number }}" required>
                        </div>
                        <div class="form-group">
                            <label for="country">Country</label>
                            <input type="text" class="form-control" id="country" name="country" value="{{ $customer->passport->country }}" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm mt-2">Update Customer</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

@endsection