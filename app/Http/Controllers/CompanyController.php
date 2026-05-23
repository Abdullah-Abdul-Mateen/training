<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index()
    {
        $companies = Company::all();
        return view('companies.index', compact('companies'));
    }

    public function add()
    {
        return view('companies.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:companies',
        ]);

        $company = new Company();
        $company->name = $request->name;
        $company->save();

        return redirect()->route('companies.index');
    }

    public function edit($id)
    {
        $company = Company::find($id);
        return view('companies.edit', compact('company'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|unique:companies,name,' . $id,
        ]);

        $company = Company::find($id);
        $company->name = $request->name;
        $company->save();

        return redirect()->route('companies.index');
    }

    public function delete($id)
    {
        $company = Company::find($id);
        $company->delete();

        return redirect()->route('companies.index');
    }
}
