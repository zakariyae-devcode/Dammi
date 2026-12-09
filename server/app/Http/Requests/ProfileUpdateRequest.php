<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $profileId = $this->route('profile') ?? $this->route('id');
        return [
            'first_name' => ['sometimes', 'nullable', 'string', 'max:255'],
            'last_name' => ['sometimes', 'nullable', 'string', 'max:255'],
            'cin' => [
                'sometimes',
                'required',
                'string',
                'regex:/^[A-Z]{1,2}[0-9]{5,6}$/',
                Rule::unique('profiles', 'cin')->ignore($profileId),
            ],
            'phone' => [
                'sometimes',
                'required',
                'string',
                'regex:/^(\+212|0)[5-7][0-9]{8}$/',
                Rule::unique('profiles', 'phone')->ignore($profileId),
            ],
            'city' => ['sometimes', 'nullable', 'string', 'max:100'],
            'address' => ['sometimes', 'nullable', 'string', 'max:255'],
            //
        ];
    }
}
