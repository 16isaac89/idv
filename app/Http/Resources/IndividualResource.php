<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class IndividualResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'uuid' => $this->uuid,
            'household_id' => $this->household_id,
            'full_name' => $this->full_name,
            'nin' => $this->nin_decrypted,
            'nin_hash' => $this->nin_hash,
            'phone_number' => $this->phone_number_decrypted,
            'sex' => $this->sex,
            'age' => $this->age,
            'age_group' => $this->age_group,
            'age_band' => $this->age_band,
            'relationship_to_head' => $this->relationship_to_head,
            'education_level' => $this->education_level,
            'employment_status' => $this->employment_status,
            'body_health_status' => $this->body_health_status,
            'voter_status' => $this->voter_status,
            'voter_category' => $this->voter_category,
            'has_nin' => $this->has_nin,
            'is_refugee' => $this->is_refugee,
            'is_immigrant' => $this->is_immigrant,
            'is_disabled' => $this->is_disabled,
            'crime_in_family' => $this->crime_in_family,
            'crime_rate_scale' => $this->crime_rate_scale,
            'crime_age' => $this->crime_age,
            'remarks' => $this->remarks,
            'created_by' => $this->created_by,
            'device_id' => $this->device_id,
            'sync_status' => $this->sync_status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'deleted_at' => $this->deleted_at,
            'household' => new HouseholdResource($this->whenLoaded('household')),
        ];
    }
}
