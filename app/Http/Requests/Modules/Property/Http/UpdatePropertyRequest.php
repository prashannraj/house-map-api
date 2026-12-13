<?php

namespace App\Http\Requests\Modules\Property\Http;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePropertyRequest extends FormRequest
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
            'municipality_id' => ['sometimes', 'uuid', 'exists:municipalities,id'],
            'organization_id' => ['sometimes', 'uuid', 'exists:organizations,id'],
            'ward_id' => ['sometimes', 'nullable', 'uuid', 'exists:wards,id'],
            'reference_number' => ['sometimes', 'nullable', 'string', 'max:100'],
            'status' => ['sometimes', 'string', 'max:30'],
        ];
    }
}
