<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MaintenanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'superadmin';
    }

    public function rules(): array
    {
        return [
            'action' => 'required|in:clear-config,clear-cache,migrate',
            'current_password' => 'required|current_password',
        ];
    }

    public function messages(): array
    {
        return [
            'current_password.current_password' => 'Password superadmin tidak sesuai.',
        ];
    }
}
