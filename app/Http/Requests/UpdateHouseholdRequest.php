<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHouseholdRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'region_id' => ['sometimes', 'exists:regions,id'],
            'district_id' => ['sometimes', 'exists:districts,id'],
            'county_id' => ['sometimes', 'exists:counties,id'],
            'sub_county_id' => ['sometimes', 'exists:sub_counties,id'],
            'parish_id' => ['sometimes', 'exists:parishes,id'],
            'village_id' => ['sometimes', 'exists:villages,id'],
            'household_head_name' => ['sometimes', 'string', 'max:255'],
            'household_head_phone' => ['nullable', 'string', 'max:20'],
            'household_size' => ['sometimes', 'integer', 'min:1'],
            'latitude' => ['nullable', 'numeric', 'between:-1.5,4.5'],
            'longitude' => ['nullable', 'numeric', 'between:29.5,35.5'],
            'consent_captured' => ['sometimes', 'boolean'],
            'consent_method' => ['nullable', 'string', 'max:255'],
            'water_source' => ['nullable', 'string', 'in:well,borehole,tap_water,rainwater,river,lake,protected_spring,unprotected_spring,other'],
            'energy_source' => ['nullable', 'string', 'in:solar,grid,generator,biogas,firewood,charcoal,kerosene,other'],
            'land_tenure' => ['nullable', 'string', 'in:owned,rented,communal,government,other'],
            'primary_income_activity' => ['nullable', 'string', 'in:farming,fishing,trade,business,formal_employment,construction,transport,services,other'],
        ];
    }
}
