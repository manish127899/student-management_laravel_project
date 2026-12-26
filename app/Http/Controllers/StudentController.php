<?php

namespace App\Http\Controllers;

use App\Http\Requests\StudentRequest;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $students = $this->filtered($request)->paginate(10)->withQueryString();

        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create', ['student' => new Student()]);
    }

    public function store(StudentRequest $request)
    {
        Student::create($this->formData($request));

        return redirect()->route('students.index')->with('success', 'Student added successfully.');
    }

    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(StudentRequest $request, Student $student)
    {
        $student->update($this->formData($request));

        return redirect()->route('students.index')->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student moved to trash.');
    }

    public function trash()
    {
        $students = Student::onlyTrashed()->latest('deleted_at')->paginate(10);

        return view('students.trash', compact('students'));
    }

    public function restore($id)
    {
        Student::onlyTrashed()->findOrFail($id)->restore();

        return redirect()->route('students.trash')->with('success', 'Student restored.');
    }

    public function export(Request $request)
    {
        $students = $this->filtered($request)->get();

        return response()->streamDownload(function () use ($students) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Admission No', 'Name', 'Class', 'Section', 'DOB', 'Guardian', 'Contact', 'Status'], ',', '"', '');

            foreach ($students as $s) {
                fputcsv($file, [$s->admission_number, $s->name, $s->class, $s->section,
                    $s->date_of_birth->format('d-m-Y'), $s->guardian_name, $s->guardian_contact, $s->status], ',', '"', '');
            }

            fclose($file);
        }, 'students.csv');
    }

    private function filtered(Request $request)
    {
        $query = Student::query();

        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        foreach (['class', 'section', 'status'] as $field) {
            if ($request->filled($field)) {
                $query->where($field, $request->$field);
            }
        }

        return $query->latest('id');
    }

    private function formData(StudentRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('students', 'public');
        }

        return $data;
    }
}