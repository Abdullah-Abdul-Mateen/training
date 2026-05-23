<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Passport;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::all();
        return view('customer.index', compact('customers'));
    }

    public function add()
    {
        return view('customer.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|integer',
            'number' => 'required|string|max:255',
            'country' => 'required|string|max:255',
        ]);

        $customer = new Customer();
        $customer->name = $request->name;
        $customer->age = $request->age;
        $customer->save();

        $passport = new Passport();
        $passport->customer_id = $customer->id;
        $passport->number = $request->number;
        $passport->country = $request->country;
        $passport->save();

        return redirect()->route('customers.index');
    }

    public function edit($id)
    {
        $customer = Customer::find($id);
        return view('customer.edit', compact('customer'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|integer',
            'number' => 'required|string|max:255',
            'country' => 'required|string|max:255',
        ]);

        $customer = Customer::find($id);
        $customer->name = $request->name;
        $customer->age = $request->age;
        $customer->save();

        $passport = $customer->passport;
        $passport->number = $request->number;
        $passport->country = $request->country;
        $passport->save();

        return redirect()->route('customers.index');
    }

    public function delete($id)
    {
        $customer = Customer::find($id);

        // to delete customer passport
        $customer->passport()->delete();

        $customer->delete();

        return redirect()->route('customers.index');
    }
}
