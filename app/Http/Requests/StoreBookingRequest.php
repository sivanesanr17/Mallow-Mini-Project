<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'bus_id' => 'required|exists:buses,id',
            'date_of_booking' => 'required|date',
            'seats' => 'required|array|min:1',
            'seats.*' => 'required|exists:seats,id',
        ];
    }
}
