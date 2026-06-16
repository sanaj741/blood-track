<?php

namespace App\Http\Requests;

use App\Enums\BloodBagStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ListBloodBagRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:255'],
            'blood_group' => ['nullable', 'string', 'max:10'],
            'status' => ['nullable', Rule::in(BloodBagStatus::values())],
            'sort_by' => ['nullable', Rule::in([
                'id',
                'bag_number',
                'blood_group',
                'donor_name',
                'collection_date',
                'expiry_date',
                'quantity_ml',
                'status',
                'created_at',
            ])],
            'sort_direction' => ['nullable', Rule::in(['asc', 'desc'])],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }
}
