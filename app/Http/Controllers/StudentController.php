<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\SchoolYear;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::with('schoolYear');

        if ($search = $request->input('search')) {
            $query->search($search);
        }

        if ($gradeLevel = $request->input('grade_level')) {
            $query->where('grade_level', $gradeLevel);
        }

        if ($section = $request->input('section')) {
            $query->where('section', $section);
        }

        if ($request->input('status') === 'active') {
            $query->active();
        } elseif ($request->input('status') === 'inactive') {
            $query->where('is_active', false);
        }

        $sortField = $request->input('sort', 'last_name');
        $sortDir = $request->input('dir', 'asc');
        $allowedSorts = ['last_name', 'lrn', 'grade_level', 'created_at'];
        if (in_array($sortField, $allowedSorts)) {
            $query->orderBy($sortField, $sortDir === 'desc' ? 'desc' : 'asc');
        }

        $students = $query->paginate(15)->withQueryString();

        $sections = Student::whereNotNull('section')
            ->distinct()
            ->orderBy('section')
            ->pluck('section');

        return view('students.index', compact('students', 'sections'));
    }

    public function create()
    {
        $schoolYears = SchoolYear::orderByDesc('start_date')->get();

        return view('students.create', compact('schoolYears'));
    }

    public function store(StoreStudentRequest $request)
    {
        Student::create($request->validated());

        return redirect()->route('students.index')->with('success', 'Student added successfully.');
    }

    public function show(Student $student)
    {
        $student->load('schoolYear');

        $borrowings = $student->borrowings()
            ->with(['bookCopy.book'])
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('students.show', compact('student', 'borrowings'));
    }

    public function edit(Student $student)
    {
        $schoolYears = SchoolYear::orderByDesc('start_date')->get();

        return view('students.edit', compact('student', 'schoolYears'));
    }

    public function update(UpdateStudentRequest $request, Student $student)
    {
        $student->update($request->validated());

        return redirect()->route('students.show', $student)->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        $activeBorrowings = $student->borrowings()->whereNull('returned_at')->exists();

        if ($activeBorrowings) {
            return back()->with('error', 'Cannot delete student with active borrowings.');
        }

        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
    }
}
