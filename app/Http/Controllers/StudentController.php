<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
public function index(Request $request)
{
    $search = $request->search;

    $students = Student::when($search, function ($query) use ($search) {
        $query->where('name', 'like', '%' . $search . '%')
              ->orWhere('course', 'like', '%' . $search . '%');
    })->get();

    return view('students.index', compact('students', 'search'));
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

        return redirect()->route('students.index');
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email',
            'phone' => 'nullable|min:10',
            'course' => 'required',
            'photo' => 'nullable|image|max:2048',
        ]);

        $data = $request->except('photo');

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('photos', 'public');
        }

        $student->update($data);

        return redirect()->route('students.index');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index');
    }
    public function export()
{
    $students = Student::all();
    $filename = "students.csv";
    $headers = [
        "Content-type" => "text/csv",
        "Content-Disposition" => "attachment; filename=$filename",
    ];
    $callback = function() use ($students) {
        $file = fopen('php://output', 'w');
        fputcsv($file, ['ID', 'Name', 'Email', 'Phone', 'Course']);
        foreach ($students as $s) {
            fputcsv($file, [$s->id, $s->name, $s->email, $s->phone, $s->course]);
        }
        fclose($file);
    };
    return response()->streamDownload($callback, $filename, $headers);
}
public function apiIndex()
{
    return response()->json(Student::all());
}

public function apiStore(Request $request)
{
    $student = Student::create([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'course' => $request->course,
    ]);

    return response()->json($student, 201);
}
}