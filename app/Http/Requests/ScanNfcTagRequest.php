<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ScanNfcTagRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'uid' => ['required', 'string', 'max:255'],
            'patient_id' => ['nullable', 'integer', 'exists:patients,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'uid.required' => 'Tag UID is required.',
            'patient_id.exists' => 'Selected patient does not exist.',
        ];
    }
}
