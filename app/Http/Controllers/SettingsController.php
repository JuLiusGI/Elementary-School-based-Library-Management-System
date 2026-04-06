<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->keyBy('key');

        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $rules = [
            // Loan periods
            'student_loan_days' => 'required|integer|min:1|max:30',
            'student_renewal_limit' => 'required|integer|min:0|max:5',
            'teacher_loan_days' => 'required|integer|min:1|max:60',
            'teacher_renewal_limit' => 'required|integer|min:0|max:5',
            'classroom_loan_days' => 'required|integer|min:1|max:365',

            // Borrowing limits
            'student_max_books' => 'required|integer|min:1|max:10',
            'teacher_max_books' => 'required|integer|min:1|max:20',
            'classroom_max_books' => 'required|integer|min:1|max:50',

            // Fines
            'fine_per_day' => 'required|numeric|min:0|max:100',
            'fine_enabled' => 'sometimes|boolean',
            'block_on_overdue' => 'sometimes|boolean',

            // Reservations
            'reservation_enabled' => 'sometimes|boolean',
            'reservation_hold_days' => 'required|integer|min:1|max:14',

            // School info
            'school_name' => 'required|string|max:255',
            'school_id' => 'nullable|string|max:50',
            'school_address' => 'nullable|string|max:255',

            // Accession
            'accession_prefix' => 'required|string|max:10',
        ];

        $validated = $request->validate($rules);

        // Handle boolean fields (unchecked checkboxes aren't submitted)
        $booleanFields = ['fine_enabled', 'block_on_overdue', 'reservation_enabled'];
        foreach ($booleanFields as $field) {
            $validated[$field] = $request->has($field) ? 'true' : 'false';
        }

        foreach ($validated as $key => $value) {
            Setting::set($key, $value);
        }

        return redirect()->route('settings.index')->with('success', 'Settings updated successfully.');
    }
}
