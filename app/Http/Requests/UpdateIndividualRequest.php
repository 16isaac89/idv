<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateIndividualRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'full_name' => ['sometimes', 'string', 'max:255'],
            'sex' => ['sometimes', 'string', 'in:male,female'],
            'age' => ['sometimes', 'integer', 'between:0,100'],
            'relationship_to_head' => ['sometimes', 'string', 'in:head,spouse,child,parent,sibling,other'],
            'nin' => ['nullable', 'string', 'size:14', 'alpha_num'],
            'phone_number' => ['nullable', 'string', 'max:20'],
            'education_level' => ['nullable', 'string', 'max:255'],
            'employment_status' => ['nullable', 'string', 'max:255'],
            'body_health_status' => ['nullable', 'string', 'max:255'],
            'voter_status' => ['sometimes', 'boolean'],
            'voter_category' => ['nullable', 'string', 'max:255'],
        ];
    }
}
