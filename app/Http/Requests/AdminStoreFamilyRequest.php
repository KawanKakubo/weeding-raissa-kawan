<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdminStoreFamilyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('web')->check();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'guests' => ['required', 'array', 'min:1'],
            'guests.*.name' => ['required', 'string', 'max:120'],
            'guests.*.phone' => ['nullable', 'string', 'max:25'],
            'guests.*.is_family_head' => ['nullable', 'boolean'],
            'guests.*.rsvp_status' => ['required', Rule::in(['pending', 'attending', 'declined'])],
            'guests.*.dietary_restrictions' => ['nullable', Rule::in(['none', 'vegan', 'lactose', 'celiac'])],
            'guests.*.child_age' => ['nullable', 'integer', 'min:0', 'max:17'],
        ];
    }
}
