<?php

namespace App\Http\Requests;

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
     * @return array<string, Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'url' => ['required', 'string', 'max:2048'],
            'custom_alias' => ['nullable', 'string', 'max:255'], // The validator for custom_alias will be handled in the service layer
            'expires_at' => ['nullable', 'date', 'after:now'], // format Y-m-d is not enforced here, but will be validated in the service layer
        ];
    }
}
