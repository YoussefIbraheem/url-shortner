<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreLinkRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'url' => ['required', 'string', 'max:2048'],
            'custom_alias' => ['nullable', 'string', 'max:255'], // The validator for custom_alias will be handled in the service layer
            'expired_at' => ['nullable', 'date', 'after:now'], // The validator for expired_at will be handled in the service layer
        ];
    }
}
