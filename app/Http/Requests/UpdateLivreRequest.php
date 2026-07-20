<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLivreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titre' => 'sometimes|required|string|max:255',
            'auteur' => 'sometimes|required|string|max:100',
            'genre' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'prix' => 'sometimes|required|numeric|min:0',
            'stock' => 'integer|min:0',
            'disponible' => 'boolean',
        ];
    }
}
