<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRsvpRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('guest')->check();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'guests' => ['required', 'array', 'min:1'],
            'guests.*.id' => ['required', 'integer', 'exists:guests,id'],
            'guests.*.rsvp_status' => ['required', Rule::in(['attending', 'declined'])],
            'guests.*.dietary_restrictions' => ['nullable', Rule::in(['none', 'vegan', 'lactose', 'celiac'])],
            'guests.*.child_age' => ['nullable', 'integer', 'min:0', 'max:17'],
        ];
    }
}
