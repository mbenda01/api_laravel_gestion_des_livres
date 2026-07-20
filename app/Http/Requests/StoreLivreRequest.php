<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLivreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titre' => 'required|string|max:255',
            'auteur' => 'required|string|max:100',
            'genre' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'prix' => 'required|numeric|min:0',
            'stock' => 'integer|min:0',
            'disponible' => 'boolean',
        ];
    }
}
