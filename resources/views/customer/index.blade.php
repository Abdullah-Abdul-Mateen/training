@extends('layouts.master')
@section('content')

    <div class="container-fluid">
        <div class="row mt-2">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <div class="card-title">Customers</div>
                    <div class="card-tools">
                        <a href="{{ route('customers.add') }}" class="btn btn-sm btn-primary">Add Customer</a>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Age</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($customers as $customer)
                                <tr>
                                    <td>{{ $customer->id }}</td>
                                    <td>{{ $customer->name }}</td>
                                    <td>{{ $customer->age }}</td>
                                    <td>
                                        <a href="{{ route('customers.edit', $customer->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                        <a href="{{ route('customers.delete', $customer->id) }}" class="btn btn-sm btn-danger">Delete</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection