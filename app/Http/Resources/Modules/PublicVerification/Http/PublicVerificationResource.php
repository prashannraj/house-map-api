<?php

namespace App\Http\Resources\Modules\PublicVerification\Http;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PublicVerificationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'verified' => $this->resource['verified'],
            'subject_type' => $this->resource['subject_type'],
            'allowed_fields' => $this->resource['allowed_fields'],
        ];
    }
}
