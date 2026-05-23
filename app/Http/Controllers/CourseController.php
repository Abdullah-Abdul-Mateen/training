<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::all();
        return view('courses.index', compact('courses'));
    }

    public function add()
    {
        return view('courses.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'duration' => 'required',
            'fee' => 'required|numeric',
        ]);

        $course = new Course();
        $course->name = $request->name;
        $course->duration = $request->duration;
        $course->fee = $request->fee;
        $course->save();
        
        return redirect()->route('courses.index');
    }

    public function edit($id)
    {
        $course = Course::find($id);
        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'duration' => 'required',
            'fee' => 'required|numeric',
        ]);

        $course = Course::find($id);
        $course->name = $request->name;
        $course->duration = $request->duration;
        $course->fee = $request->fee;
        $course->save();
        
        return redirect()->route('courses.index');
    }

    public function delete($id)
    {
        $course = Course::find($id);
        $course->delete();
        
        return redirect()->route('courses.index');
    }
}
