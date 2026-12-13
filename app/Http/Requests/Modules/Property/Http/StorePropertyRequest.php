<?php

namespace App\Http\Requests\Modules\Property\Http;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StorePropertyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'municipality_id' => ['required', 'uuid', 'exists:municipalities,id'],
            'organization_id' => ['required', 'uuid', 'exists:organizations,id'],
            'ward_id' => ['nullable', 'uuid', 'exists:wards,id'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'status' => ['sometimes', 'string', 'max:30'],
        ];
    }
}
