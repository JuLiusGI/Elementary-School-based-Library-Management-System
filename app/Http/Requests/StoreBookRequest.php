<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:500'],
            'author' => ['nullable', 'string', 'max:255'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'isbn' => ['nullable', 'string', 'max:20'],
            'publication_year' => ['nullable', 'integer', 'min:1900', 'max:'.(date('Y') + 1)],
            'edition' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
            'subject_id' => ['nullable', 'exists:categories,id'],
            'grade_level_id' => ['nullable', 'exists:categories,id'],
            'material_type' => ['required', 'in:textbook,fiction,reference'],
            'initial_copies' => ['required', 'integer', 'min:1', 'max:50'],
            'condition' => ['required', 'in:new,good,fair,poor,damaged'],
            'acquisition_type' => ['required', 'in:purchased,donated,deped_issued,transferred'],
            'acquisition_date' => ['nullable', 'date'],
            'shelf_location' => ['nullable', 'string', 'max:50'],
        ];
    }
}
