<?php

namespace App\Http\Requests;

use App\Rules\PokemonNotExistsInPokeApi;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCustomPokemonRequest extends FormRequest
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
        $customPokemonId = $this->route('id');

        return [
            'name' => [
                'sometimes',
                'string',
                'max:255',
                'regex:/^[a-zA-Z0-9\-_]+$/',
                Rule::unique('custom_pokemons', 'name')->ignore($customPokemonId),
                PokemonNotExistsInPokeApi::make($customPokemonId ? (int) $customPokemonId : null),
            ],
            'data' => [
                'sometimes',
                'array',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.regex' => 'Pokemon name can only contain letters, numbers, hyphens, and underscores.',
            'name.unique' => 'A custom Pokemon with this name already exists.',
            'data.array' => 'Pokemon data must be an array.',
        ];
    }
}

