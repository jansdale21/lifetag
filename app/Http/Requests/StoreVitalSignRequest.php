<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVitalSignRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'measurement_datetime' => ['nullable', 'date', 'before_or_equal:now'],
            'measurement_date' => ['required_without:measurement_datetime', 'date', 'before_or_equal:today'],
            'measurement_time' => ['required_with:measurement_date', 'date_format:H:i'],
            'temperature' => ['nullable', 'numeric', 'min:30', 'max:45'],
            'pulse_rate' => ['nullable', 'integer', 'min:30', 'max:250'],
            'respiratory_rate' => ['nullable', 'integer', 'min:5', 'max:60'],
            'blood_pressure' => ['nullable', 'string', 'max:20', 'regex:/^\d{2,3}\/\d{2,3}$/'],
            'oxygen_saturation' => ['nullable', 'integer', 'min:70', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'visit_id' => ['nullable', 'exists:visits,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'measurement_datetime.required' => 'Measurement date and time is required.',
            'temperature.min' => 'Temperature seems too low. Please verify.',
            'temperature.max' => 'Temperature seems too high. Please verify.',
            'blood_pressure.regex' => 'Blood pressure must be in format: 120/80',
        ];
    }
}
