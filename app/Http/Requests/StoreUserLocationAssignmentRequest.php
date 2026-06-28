<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserLocationAssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', 'exists:users,id'],
            'role_scope' => ['required', 'string', 'max:255'],
            'village_id' => ['nullable', 'exists:villages,id'],
            'parish_id' => ['nullable', 'exists:parishes,id'],
            'sub_county_id' => ['nullable', 'exists:sub_counties,id'],
            'county_id' => ['nullable', 'exists:counties,id'],
            'district_id' => ['nullable', 'exists:districts,id'],
            'region_id' => ['nullable', 'exists:regions,id'],
            'is_active' => ['boolean'],
        ];
    }
}
