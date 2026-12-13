<?php

namespace App\Http\Resources\Modules\Property\Http;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LandParcelResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'municipality_id' => $this->municipality_id,
            'ward_id' => $this->ward_id,
            'reference_number' => $this->reference_number,
            'status' => $this->status,
            'municipality' => $this->whenLoaded('municipality'),
            'ward' => $this->whenLoaded('ward'),
            'property_relationships' => $this->whenLoaded('propertyRelationships'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
