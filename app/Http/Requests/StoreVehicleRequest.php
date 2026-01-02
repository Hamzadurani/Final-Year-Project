<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVehicleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'         => ['required', 'string', 'max:255'],
            'type'         => ['required', 'string'],
            'model'        => ['required', 'string', 'max:255'],
            'capacity'     => ['required', 'string'],
            'daily_rate'   => ['required', 'numeric', 'min:0'],
            'status'       => ['required', 'in:available,booked'],
            'image'        => ['nullable', 'image', 'max:2048'],
            'icon'         => ['nullable', 'file', 'mimes:jpg,jpeg,png,gif,svg', 'max:2048'],
            'feature1'     => ['nullable', 'string', 'max:255'],
            'feature2'     => ['nullable', 'string', 'max:255'],
            'feature3'     => ['nullable', 'string', 'max:255'],
            'feature4'     => ['nullable', 'string', 'max:255'],
            'description'  => ['nullable', 'string', 'max:1000'],
        ];
    }
}

?>
