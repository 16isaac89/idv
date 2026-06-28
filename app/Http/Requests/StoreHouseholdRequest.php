<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreHouseholdRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'region_id' => ['required', 'exists:regions,id'],
            'district_id' => ['required', 'exists:districts,id'],
            'county_id' => ['required', 'exists:counties,id'],
            'sub_county_id' => ['required', 'exists:sub_counties,id'],
            'parish_id' => ['required', 'exists:parishes,id'],
            'village_id' => ['required', 'exists:villages,id'],
            'household_head_name' => ['required', 'string', 'max:255'],
            'household_head_phone' => ['nullable', 'string', 'max:20'],
            'household_size' => ['required', 'integer', 'min:1'],
            'latitude' => ['nullable', 'numeric', 'between:-1.5,4.5'],
            'longitude' => ['nullable', 'numeric', 'between:29.5,35.5'],
            'consent_captured' => ['required', 'boolean', 'accepted'],
            'consent_method' => ['required_with:consent_captured', 'nullable', 'string', 'max:255'],
            'water_source' => ['nullable', 'string', 'in:well,borehole,tap_water,rainwater,river,lake,protected_spring,unprotected_spring,other'],
            'energy_source' => ['nullable', 'string', 'in:solar,grid,generator,biogas,firewood,charcoal,kerosene,other'],
            'land_tenure' => ['nullable', 'string', 'in:owned,rented,communal,government,other'],
            'primary_income_activity' => ['nullable', 'string', 'in:farming,fishing,trade,business,formal_employment,construction,transport,services,other'],
        ];
    }
}
