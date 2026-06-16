<?php

namespace App\Http\Requests;

use App\Enums\BloodBagStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBloodBagRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'refrigerator_id' => ['required', 'integer', 'exists:refrigerators,id'],
            'bag_number' => ['required', 'string', 'max:255', 'unique:blood_bags,bag_number'],
            'blood_group' => ['required', 'string', 'max:10'],
            'donor_name' => ['required', 'string', 'max:255'],
            'collection_date' => ['required', 'date'],
            'expiry_date' => ['required', 'date', 'after_or_equal:collection_date'],
            'quantity_ml' => ['required', 'integer', 'min:1'],
            'status' => ['required', Rule::in(BloodBagStatus::values())],
        ];
    }
}
