<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOfferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'               => ['required', 'string', 'max:255'],
            'description'         => ['required', 'string'],
            'category'            => ['required', 'in:Special Transport Rental Offers,Seasonal & Festive Promotions,Combo & Corporate Offers'],
            'discount_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'price'               => ['required', 'numeric', 'min:0'],
            'start_date'          => ['required', 'date'],
            'end_date'            => ['required', 'date'],
            'image'               => ['nullable', 'file', 'mimes:jpg,jpeg,png,gif,svg', 'max:2048'],
        ];
    }
}
