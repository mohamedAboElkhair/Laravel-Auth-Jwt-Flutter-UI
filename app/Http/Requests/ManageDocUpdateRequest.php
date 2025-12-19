<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ManageDocUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Adjust authorization as needed
    }

    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'string', 'max:255'],
            'unitId' => ['sometimes', 'integer', 'exists:manage_units,id'],
            'doc' => ['sometimes', 'file', 'mimes:pdf,doc,docx,png,jpg,jpeg', 'max:5120']
        ];
    }
}
