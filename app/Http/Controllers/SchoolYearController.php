<?php

namespace App\Http\Controllers;

use App\Models\SchoolYear;
use Illuminate\Http\Request;

class SchoolYearController extends Controller
{
    public function index()
    {
        $schoolYears = SchoolYear::withCount(['students', 'borrowings'])
            ->orderByDesc('start_date')
            ->get();

        return view('school-years.index', compact('schoolYears'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:school_years,name',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        $validated['is_current'] = false;
        $validated['is_archived'] = false;

        SchoolYear::create($validated);

        return redirect()->route('school-years.index')->with('success', 'School year created successfully.');
    }

    public function setCurrent(SchoolYear $schoolYear)
    {
        if ($schoolYear->is_archived) {
            return back()->with('error', 'Cannot set an archived school year as current.');
        }

        // Unset all current
        SchoolYear::where('is_current', true)->update(['is_current' => false]);

        $schoolYear->update(['is_current' => true]);

        return back()->with('success', "{$schoolYear->name} is now the current school year.");
    }

    public function archive(SchoolYear $schoolYear)
    {
        if ($schoolYear->is_current) {
            return back()->with('error', 'Cannot archive the current school year. Set a different year as current first.');
        }

        $schoolYear->update(['is_archived' => true]);

        return back()->with('success', "{$schoolYear->name} has been archived.");
    }
}
