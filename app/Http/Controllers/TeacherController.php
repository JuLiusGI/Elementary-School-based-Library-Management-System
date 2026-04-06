<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $query = User::teachers();

        if ($search = $request->input('search')) {
            $query->search($search);
        }

        if ($gradeLevel = $request->input('grade_level')) {
            $query->where('grade_level', $gradeLevel);
        }

        if ($request->input('status') === 'active') {
            $query->active();
        } elseif ($request->input('status') === 'inactive') {
            $query->where('is_active', false);
        }

        $teachers = $query->orderBy('name')->paginate(15)->withQueryString();

        return view('teachers.index', compact('teachers'));
    }

    public function show(User $teacher)
    {
        $borrowings = $teacher->borrowings()
            ->with(['bookCopy.book'])
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('teachers.show', compact('teacher', 'borrowings'));
    }
}
