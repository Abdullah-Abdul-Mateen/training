<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    public function add()
    {
        return view('students.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'age' => 'required|integer',
            'roll_no' => 'required|unique:students',
            'phone_no' => 'required',
        ]);

        $student = new Student();
        $student->name = $request->name;
        $student->age = $request->age;
        $student->roll_no = $request->roll_no;
        $student->phone_no = $request->phone_no;
        $student->save();
        
        return redirect()->route('students.index');
    }

    public function edit($id)
    {
        $student = Student::find($id);
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'age' => 'required|integer',
            'roll_no' => 'required|unique:students,roll_no,' . $id,
            'phone_no' => 'required',
        ]);

        $student = Student::find($id);
        $student->name = $request->name;
        $student->age = $request->age;
        $student->roll_no = $request->roll_no;
        $student->phone_no = $request->phone_no;
        $student->save();
        
        return redirect()->route('students.index');
    }

    public function delete($id)
    {
        $student = Student::find($id);
        $student->delete();
        
        return redirect()->route('students.index');
    }
}
