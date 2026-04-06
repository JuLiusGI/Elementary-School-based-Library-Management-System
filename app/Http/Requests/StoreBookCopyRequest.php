<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookCopyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'copies' => ['required', 'integer', 'min:1', 'max:50'],
            'condition' => ['required', 'in:new,good,fair,poor,damaged'],
            'acquisition_type' => ['required', 'in:purchased,donated,deped_issued,transferred'],
            'acquisition_date' => ['nullable', 'date'],
            'shelf_location' => ['nullable', 'string', 'max:50'],
        ];
    }
}
