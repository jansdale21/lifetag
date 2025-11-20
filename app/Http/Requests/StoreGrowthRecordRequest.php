<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGrowthRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'measurement_date' => ['required', 'date', 'before_or_equal:today'],
            'weight' => ['nullable', 'numeric', 'min:0', 'max:500'],
            'height' => ['nullable', 'numeric', 'min:0', 'max:300'],
            'head_circumference' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'weight_for_age_percentile' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'height_for_age_percentile' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'weight_for_height_percentile' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'bmi_for_age_percentile' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'head_circumference_percentile' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'developmental_milestones' => ['nullable', 'string', 'max:1000'],
            'nutrition_notes' => ['nullable', 'string', 'max:1000'],
            'behavior_sleep_notes' => ['nullable', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'visit_id' => ['nullable', 'exists:visits,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'measurement_date.required' => 'Measurement date is required.',
            'measurement_date.before_or_equal' => 'Measurement date cannot be in the future.',
            'weight.numeric' => 'Weight must be a valid number.',
            'height.numeric' => 'Height must be a valid number.',
        ];
    }
}
