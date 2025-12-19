<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ManageDocStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Adjust authorization as needed
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'unitId' => ['required', 'integer', 'exists:manage_units,id'],
            'doc' => ['required', 'file', 'mimes:pdf,doc,docx,png,jpg,jpeg', 'max:5120']
        ];
    }
}
