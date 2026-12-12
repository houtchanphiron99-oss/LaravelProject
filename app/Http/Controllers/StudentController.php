<?php
namespace App\Http\Controllers;

use App\Models\Student;
use App\Http\Requests\StoreStudentRequest;

class StudentController extends Controller
{
    public function fnStudent()
    {
        $students = Student::all();

        return view('student_information', compact('students'));
    }

    public function fnShowstudentform()
    {
        return view('student_form');
    }

    public function fnCreatestudent(StoreStudentRequest $request)
    {
        $data = $request->validated();

        Student::create($data);

        return redirect('/student_information')
            ->with('success', 'Student registered successfully!');
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);

        $student->delete();

        return redirect('/student_information')
            ->with('success', 'Student deleted successfully!');
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);

        return view('student_edit', compact('student'));
    }
}
