<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FetchPokemonInfoRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'names' => [
                'required',
                'array',
                'max:100',
            ],
            'names.*' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-zA-Z0-9\-_]+$/',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'names.required' => 'Pokemon names array is required.',
            'names.array' => 'Pokemon names must be an array.',
            'names.max' => 'Maximum 100 Pokemon names allowed per request.',
            'names.*.required' => 'Each Pokemon name is required.',
            'names.*.string' => 'Each Pokemon name must be a string.',
            'names.*.regex' => 'Pokemon name can only contain letters, numbers, hyphens, and underscores.',
        ];
    }
}

