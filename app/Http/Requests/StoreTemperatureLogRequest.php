<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTemperatureLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'refrigerator_id' => ['required', 'integer', 'exists:refrigerators,id'],
            'temperature' => ['required', 'numeric', 'between:-50,50'],
            'recorded_at' => ['required', 'date'],
        ];
    }
}
