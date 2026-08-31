<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // The actual validation happens in the controller or via routes
    }

    public function rules(): array
    {
        return [
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'schedule_id' => 'required|exists:schedules,id',
            'total_passengers' => 'required|integer|min:1|max:5',

            'passengers' => 'required|array',
            'passengers.*.title' => 'required|string|in:Mr,Mrs,Ms',
            'passengers.*.name' => 'required|string|max:255',
            'passengers.*.identity_type' => 'required|string|in:KTP,Passport',
            'passengers.*.identity_number' => 'required|string|max:20',
            'passengers.*.seat_number' => 'required|string|max:10',

            'options' => 'nullable|array',
            'options.*.selected' => 'nullable|boolean',
            'options.*.quantity' => 'nullable|integer|min:1'
        ];
    }
}
