<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Enums\BloodType;
use App\Enums\Urgency;
class BloodRequestRequest extends FormRequest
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
            'patient_name'  => ['required', 'string', 'max:100'],
            'patient_age'   => ['required', 'integer', 'min:0', 'max:120'],
            'hospital_name' => ['required', 'string', 'max:150', 'exists:hospitals,name'],
            'blood_type'    => ['required', Rule::enum(BloodType::class)],
            'units_needed'  => ['required', 'integer', 'min:1', 'max:10'],
            'urgency'       => ['required', Rule::enum(Urgency::class)],
            'contact_phone' => ['required', 'regex:/^(\+212|0)[5-7][0-9]{8}$/'],
            'notes'         => ['nullable', 'string', 'max:500'],
        ];
    }
}
