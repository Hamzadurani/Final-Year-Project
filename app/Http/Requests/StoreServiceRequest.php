<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'         => ['required', 'string', 'max:255'],
            'category'     => ['required', 'string', 'max:255'],
            'description'  => ['required', 'string'],
            'price'        => ['required', 'numeric', 'min:0'],
            'availability' => ['required', 'boolean'],
            'icon'         => ['nullable', 'file', 'mimes:jpg,jpeg,png,gif,svg', 'max:2048'],
            'image'        => ['nullable', 'file', 'mimes:jpg,jpeg,png,gif,svg', 'max:2048'],
        ];
    }
}
