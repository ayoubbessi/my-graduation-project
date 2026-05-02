<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UpdateTripRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // التحقق من أن المستخدم مسجل الدخول، وهو السائق، والرحلة تخصه
        $trip = $this->route('trip');
        return Auth::check() && Auth::user()->role === 'driver' && $trip && $trip->user_id === Auth::id();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'origin' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'departure_time' => 'required|date|after:now',
            'available_seats' => 'required|integer|min:1',
            'price' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'allows_packages' => 'boolean',
            'package_price' => 'nullable|numeric|min:0',
        ];
    }
}
