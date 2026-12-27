<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $students = Student::when($search, function($q) use ($search){
            $q->where('name','like',"%$search%")->orWhere('email','like',"%$search%")->orWhere('course','like',"%$search%");
        })->latest()->get();
        return view('students.index', compact('students','search'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $request->validate([
    'name' => 'required|min:3',
    'email' => 'required|email|unique:students',
    'phone' => 'nullable|min:10',
    'course' => 'required',
    'photo' => 'nullable|image|max:2048',
]);

$data = $request->except('photo');

if ($request->hasFile('photo')) {
    $data['photo'] = $request->file('photo')->store('photos', 'public');
}

Student::create($data);
        return redirect()->route('students.index')->with('success','Student added!');
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:students,email,'.$student->id,
            'phone' => 'nullable|min:10',
            'course' => 'required',
        ]);
        $student->update($request->all());
        return redirect()->route('students.index')->with('success','Student updated!');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success','Student deleted!');
    }
}