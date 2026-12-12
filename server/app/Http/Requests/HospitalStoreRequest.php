<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class HospitalStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return ture;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "name"=>[
                "required",
                "string",
                "max:255",
                Rule::unique('hospitals', 'name')->where(function ($query) {
                    return $query->where('city', $this->input('city'));
                }),
            ],
            "city"=>["required",'string',"max:255"],
            "address"=>["required",'string',"max:255"],
            "phone"=>["required","regex:/^(\+212|0)[5-7][0-9]{8}$/"],
            "latitude" => ["nullable", "numeric", "between:-90,90"],
            "longitude" => ["nullable", "numeric", "between:-180,180"],
        ];
        
    }
    public function messages(): array
    {
        return [
            'name.unique' => 'هذا المستشفى مسجّل مسبقًا في هذه المدينة.',
        ];
    }
}
