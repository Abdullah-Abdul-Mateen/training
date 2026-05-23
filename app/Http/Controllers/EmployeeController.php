<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Company;
use App\Models\Role;

class EmployeeController extends Controller
{
    public function many()
    {
        // $employee = Employee::findOrFail(4);
        // echo $employee->first_name . ' ' . $employee->last_name . '<br>';
        // foreach ($employee->roles as $role) {
        //     echo $role->name . '<br>';
        // }

        $role = Role::findOrFail(3);
        echo $role->name . '<br>';
        foreach ($role->employees as $employee) {
            echo $employee->first_name . ' ' . $employee->last_name . '<br>';
        }
    }

    public function index()
    {
        $employees = Employee::all();
        return view('employees.index', compact('employees'));
    }

    public function add()
    {
        $companies = Company::all();
        $roles = Role::all();
        return view('employees.add', compact('companies', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|max:255',
            'last_name' => 'required|max:255',
            'company_id' => 'required|exists:companies,id',
            'roles' => 'array|exists:roles,id',
        ]);
        
        $employee = new Employee();
        $employee->company_id = $request->company_id;
        $employee->first_name = $request->first_name;
        $employee->last_name = $request->last_name;
        $employee->save();

        // attach detach sync roles
        $employee->roles()->sync($request->roles);

        return redirect()->route('employees.index');
    }

    public function edit($id)
    {
        $employee = Employee::findOrFail($id);
        $companies = Company::all();
        $roles = Role::all();
        return view('employees.edit', compact('employee', 'companies', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'first_name' => 'required|max:255',
            'last_name' => 'required|max:255',
            'company_id' => 'required|exists:companies,id',
            'roles' => 'array|exists:roles,id',
        ]);
        
        $employee = Employee::findOrFail($id);
        $employee->company_id = $request->company_id;
        $employee->first_name = $request->first_name;
        $employee->last_name = $request->last_name;
        $employee->save();

        $employee->roles()->sync($request->roles);

        return redirect()->route('employees.index');
    }

    public function delete($id)
    {
        $employee = Employee::findOrFail($id);
        $employee->roles()->detach();
        $employee->delete();
        return redirect()->route('employees.index');
    }
}
