<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserLocationAssignmentResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'region_id' => $this->region_id,
            'district_id' => $this->district_id,
            'county_id' => $this->county_id,
            'sub_county_id' => $this->sub_county_id,
            'parish_id' => $this->parish_id,
            'village_id' => $this->village_id,
            'role_scope' => $this->role_scope,
            'is_active' => $this->is_active,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'deleted_at' => $this->deleted_at,
            'user' => new UserResource($this->whenLoaded('user')),
            'region' => new RegionResource($this->whenLoaded('region')),
            'district' => new DistrictResource($this->whenLoaded('district')),
            'county' => new CountyResource($this->whenLoaded('county')),
            'sub_county' => new SubCountyResource($this->whenLoaded('subCounty')),
            'parish' => new ParishResource($this->whenLoaded('parish')),
            'village' => new VillageResource($this->whenLoaded('village')),
        ];
    }
}
