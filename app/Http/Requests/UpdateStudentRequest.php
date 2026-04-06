<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'lrn' => ['required', 'string', 'size:12', Rule::unique('students', 'lrn')->ignore($this->route('student'))],
            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'suffix' => ['nullable', 'string', 'max:20'],
            'grade_level' => ['required', 'in:kinder,grade_1,grade_2,grade_3,grade_4,grade_5,grade_6'],
            'section' => ['nullable', 'string', 'max:50'],
            'guardian_name' => ['nullable', 'string', 'max:255'],
            'guardian_contact' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
            'is_active' => ['boolean'],
            'school_year_id' => ['nullable', 'exists:school_years,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'lrn.size' => 'The LRN must be exactly 12 characters.',
            'lrn.unique' => 'This LRN is already registered.',
        ];
    }
}
