<?php

namespace App\Http\Resources\Modules\Property\Http;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PropertyResource extends JsonResource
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
            'organization_id' => $this->organization_id,
            'ward_id' => $this->ward_id,
            'reference_number' => $this->reference_number,
            'status' => $this->status,
            'municipality' => $this->whenLoaded('municipality'),
            'organization' => $this->whenLoaded('organization'),
            'ward' => $this->whenLoaded('ward'),
            'addresses' => $this->whenLoaded('addresses'),
            'owner_relationships' => $this->whenLoaded('ownerRelationships'),
            'parcel_relationships' => $this->whenLoaded('parcelRelationships'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
