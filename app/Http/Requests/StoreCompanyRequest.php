<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCompanyRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'cif' => ['required', 'string', 'max:10'],
            'email' => ['required', 'email', 'max:255', 'unique:companies,email'],
            'phone' => ['required', 'string', 'max:20', 'unique:companies,phone'],
            'website' => ['required', 'string', 'max:255'],
            'logo_url' => ['nullable', 'string', 'max:255'],
            'advance_booking_days' => ['nullable', 'integer', 'min:0'],
            'cancellation_notice_hours' => ['nullable', 'integer', 'min:0'],
            'rescheduling_notice_hours' => ['nullable', 'integer', 'min:0'],
            'payment_type' => ['required', 'in:manual,bank'],
            'requires_confirmation' => ['sometimes', 'boolean'],
            'allow_recurring' => ['sometimes', 'boolean'],
            'address' => ['nullable', 'string', 'max:255'],
            'postal_code' => ['nullable', 'string', 'max:10'],
            'country' => ['nullable', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
        ];
    }
}
