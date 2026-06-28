<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class HouseholdResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'uuid' => $this->uuid,
            'household_code' => $this->household_code,
            'region_id' => $this->region_id,
            'district_id' => $this->district_id,
            'county_id' => $this->county_id,
            'sub_county_id' => $this->sub_county_id,
            'parish_id' => $this->parish_id,
            'village_id' => $this->village_id,
            'household_head_name' => $this->household_head_name,
            'household_head_phone' => $this->household_head_phone_decrypted,
            'household_size' => $this->household_size,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'gps_accuracy' => $this->gps_accuracy,
            'consent_captured' => $this->consent_captured,
            'consent_method' => $this->consent_method,
            'consent_at' => $this->consent_at,
            'water_source' => $this->water_source,
            'energy_source' => $this->energy_source,
            'land_tenure' => $this->land_tenure,
            'primary_income_activity' => $this->primary_income_activity,
            'secondary_income_activity' => $this->secondary_income_activity,
            'agriculture_crops' => $this->agriculture_crops,
            'livestock_kept' => $this->livestock_kept,
            'fishing_activity' => $this->fishing_activity,
            'meals_per_day' => $this->meals_per_day,
            'vulnerability_indicators' => $this->vulnerability_indicators,
            'asset_ownership' => $this->asset_ownership,
            'status' => $this->status,
            'sync_status' => $this->sync_status,
            'created_by' => $this->created_by,
            'reviewed_by' => $this->reviewed_by,
            'approved_by' => $this->approved_by,
            'flagged_reason' => $this->flagged_reason,
            'rejected_reason' => $this->rejected_reason,
            'device_id' => $this->device_id,
            'last_synced_at' => $this->last_synced_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'deleted_at' => $this->deleted_at,
            'region' => new RegionResource($this->whenLoaded('region')),
            'district' => new DistrictResource($this->whenLoaded('district')),
            'county' => new CountyResource($this->whenLoaded('county')),
            'sub_county' => new SubCountyResource($this->whenLoaded('subCounty')),
            'parish' => new ParishResource($this->whenLoaded('parish')),
            'village' => new VillageResource($this->whenLoaded('village')),
            'individuals_count' => $this->whenCounted('individuals'),
            'individuals' => IndividualResource::collection($this->whenLoaded('individuals')),
            'status_logs' => HouseholdStatusLogResource::collection($this->whenLoaded('statusLogs')),
            'created_by_user' => new UserResource($this->whenLoaded('createdBy')),
        ];
    }
}
