<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdminUpdateGuestRequest extends FormRequest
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
            'phone' => ['nullable', 'string', 'max:25'],
            'is_family_head' => ['nullable', 'boolean'],
            'rsvp_status' => ['required', Rule::in(['pending', 'attending', 'declined'])],
            'dietary_restrictions' => ['nullable', Rule::in(['none', 'vegan', 'lactose', 'celiac'])],
            'child_age' => ['nullable', 'integer', 'min:0', 'max:17'],
        ];
    }
}
