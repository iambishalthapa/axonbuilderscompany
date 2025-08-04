<?php

// app/Http/Requests/ContactRequest.php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'fullname' => ['required', 'regex:/^[a-zA-Z\s]+$/', 'max:100'],
            'email' => [
                'required',
                'email',
                'regex:/^[a-zA-Z0-9._%+-]+@(gmail\.com|yahoo\.com|hotmail\.com)$/i'
            ],
            'phone' => ['required', 'digits:10'],
            'message' => ['required', 'string', 'min:100', 'max:500']
        ];
    }

    public function messages(): array
    {
        return [
            'fullname.regex' => 'Full name must only contain letters and spaces.',
            'email.regex' => 'Only Gmail, Yahoo, or Hotmail addresses are accepted.',
            'phone.digits' => 'Phone number must be exactly 10 digits.',
        ];
    }
}
