<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCustomerBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_name'       => ['required', 'string', 'max:255'],
            'phone_number'        => ['required', 'string', 'max:20'],
            'email'               => ['nullable', 'email', 'max:255'],
            'vehicle_type'        => ['required', 'string'],
            'distance'            => ['nullable', 'integer', 'min:0'],
            'capacity'            => ['nullable', 'string', 'max:50'],
            'frequency'           => ['nullable', 'string'],
            'air_conditioned'     => ['nullable', 'string'],
            'driver_option'       => ['nullable', 'string'],
            'pickup_location'     => ['required', 'string', 'max:255'],
            'dropoff_location'    => ['required', 'string', 'max:255'],
            'pickup_date'         => ['required', 'date', 'after_or_equal:today'],
            'return_date'         => ['nullable', 'date', 'after_or_equal:pickup_date'],
            'special_requirements' => ['nullable', 'string'],
        ];
    }
}
