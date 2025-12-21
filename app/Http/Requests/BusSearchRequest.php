<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BusSearchRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'origin' => ['required', 'string'],
            'destination' => ['required', 'string', 'different:origin'],
            'date' => ['required', 'date'],
        ];
    }
}
