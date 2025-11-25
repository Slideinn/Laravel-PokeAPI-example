<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBannedPokemonRequest extends FormRequest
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
            'name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-zA-Z0-9\-_]+$/',
                Rule::unique('banned_pokemons', 'name'),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Pokemon name is required.',
            'name.unique' => 'This Pokemon is already banned.',
            'name.regex' => 'Pokemon name can only contain letters, numbers, hyphens, and underscores.',
        ];
    }
}

