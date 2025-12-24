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

   
    public function create()
    {
        return view('students.create');
    }

    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'   => 'required|string|max:225',
            'email'  => 'required|email|unique:student,email',
            'phone'  => 'required|string|max:20',
            'course' => 'required|string|max:225',
            'city'   => 'required|string|max:225',
        ]);

        Student::create($validated);

        return redirect()->route('students.index')
            ->with('success', 'Student created successfully!');
    }

    
    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view('students.edit', compact('student'));
    }

    
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $validated = $request->validate([
            'name'   => 'required|string|max:225',
            'email'  => 'required|email|unique:student,email,' . $student->id,
            'phone'  => 'required|string|max:20',
            'course' => 'required|string|max:225',
            'city'   => 'required|string|max:225',
        ]);

        $student->update($validated);

        return redirect()->route('students.index')
            ->with('success', 'Student updated successfully!');
    }

   
    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }
}

/*
DB_CONNECTION=mysql
DB_HOST=switchback.proxy.rlwy.net:20864
DB_PORT=20864
DB_DATABASE=railway 
DB_USERNAME=root
DB_PASSWORD=giktORrDvcxowVfwtazGmGoSVHkNKflb

*/