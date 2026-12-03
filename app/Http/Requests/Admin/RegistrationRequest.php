<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class RegistrationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'family_name' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'job' => 'nullable|string|max:255',
            'family_phone' => 'nullable|string|max:15',
            'residence_number' => 'nullable|string|max:255',
            'family_age' => 'nullable|integer',
            'ownership' => 'nullable|string',
            'family_blood_group' => 'nullable|string',
            'family_skills'     => 'array',
            'family_skills.*'   => 'integer|exists:skills,id',

            'description' => 'nullable|string',
            'name.*' => 'nullable|string|max:255',
            'relationship.*' => 'nullable|string',
            'phone.*' => 'nullable|string|max:15',
            'age.*' => 'nullable|integer',
            'job_education.*' => 'nullable|string|max:255',
            'blood_group.*' => 'nullable|string',

            'member_skills'       => 'array',
            'member_skills.*'     => 'array',
            'member_skills.*.*'   => 'integer|exists:skills,id',
        ];
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'family_name.required' => 'Please enter Family member name.',

        ];
    }
}
