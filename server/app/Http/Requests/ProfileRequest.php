<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProfileRequest extends FormRequest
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
        return [
            "first_name"=>['nullable','string','max:255'],
            "last_name" =>['nullable','string','max:255'],
            "cin" =>['required','regex/:^[A-Z]{1,2}[0,9]{5,6}$/',Rule::unique('profiles','cin')->ignore($profileId)],
            "phone"=>["required","regex:/^(\+212|0)[5-7][0-9]{8}$/",Rule::unique('profiles','cin')->ignore($profileId)],
            'city' => ['nullable', 'string', 'max:100'],
            'address'=> ['nullable', 'string', 'max:255'],
        ];
    }
}
