<?php

namespace App\Http\Requests;

use App\Enums\BloodBagStatus;
use App\Models\BloodBag;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBloodBagRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $bloodBagId = $this->route('blood_bag');
        $bloodBag = is_numeric($bloodBagId) ? BloodBag::find($bloodBagId) : null;
        $collectionDate = $this->input('collection_date');
        $expiryDateRules = ['sometimes', 'date'];

        if ($collectionDate || $bloodBag?->collection_date) {
            $expiryDateRules[] = 'after_or_equal:' . ($collectionDate ?? $bloodBag->collection_date->toDateString());
        }

        return [
            'refrigerator_id' => ['sometimes', 'integer', 'exists:refrigerators,id'],
            'bag_number' => ['sometimes', 'required', 'string', 'max:255', Rule::unique('blood_bags', 'bag_number')->ignore($bloodBagId)],
            'blood_group' => ['sometimes', 'required', 'string', 'max:10'],
            'donor_name' => ['sometimes', 'required', 'string', 'max:255'],
            'collection_date' => ['sometimes', 'date'],
            'expiry_date' => $expiryDateRules,
            'quantity_ml' => ['sometimes', 'integer', 'min:1'],
            'status' => ['sometimes', Rule::in(BloodBagStatus::values())],
        ];
    }
}
