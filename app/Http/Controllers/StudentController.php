<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Department;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('department')->get();
        $departments = Department::all();

        return view('students.index', compact('students', 'departments'));
    }

    public function create()
    {
        $departments = Department::all();
        return view('students.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'age' => 'required|numeric',
            'department_id' => 'required|exists:departments,id',
            'image' => 'nullable|image'
        ]);

        if ($request->hasFile('image')) {
            $filename = $request->file('image')->getClientOriginalName();

            $data['image'] = $request->file('image')->storeAs(
                'students',
                $filename,
                'public'
            );
        }

        Student::create($data);

        return redirect()->route('students.index');
    }

    public function edit(Student $student)
    {
        $departments = Department::all();

        return view('students.edit', compact('student', 'departments'));
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'name' => 'required',
            'age' => 'required|numeric',
            'department_id' => 'required|exists:departments,id',
            'image' => 'nullable|image'
        ]);

        if ($request->hasFile('image')) {

            if ($student->image && Storage::disk('public')->exists($student->image)) {
                Storage::disk('public')->delete($student->image);
            }

            $filename = $request->file('image')->getClientOriginalName();

            $data['image'] = $request->file('image')->storeAs(
                'students',
                $filename,
                'public'
            );
        }

        $student->update($data);

        return redirect()->route('students.index');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index');
    }
}