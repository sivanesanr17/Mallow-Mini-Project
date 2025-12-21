<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\SeatCapacityRule;
use App\Rules\PreventSeatChangeIfBooked;

class UpdateBusRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $bus = $this->route('bus');
        return [
            'bus_name' => 'required|string|max:100',
            'bus_type' => 'required|string|max:255',
            'origin' => 'required|string|max:255',
            'destination' => 'required|string|max:255|different:origin',
            'departure_time' => 'required|date_format:H:i',
            'arrival_time' => 'required|date_format:H:i|after:departure_time',
            'price_per_seat' => 'required|numeric|min:0',
            'total_seats' => [
                'required',
                'integer',
                'min:5',
                'max:70',
                'multiple_of:5',
                new SeatCapacityRule($bus),
                new PreventSeatChangeIfBooked($bus),
            ],
        ];
    }
}
