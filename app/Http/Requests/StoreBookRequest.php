<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // 
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'titre' => 'required|string|min:2|max:255',
            'isbn' => 'required|string|unique:books,isbn,' . $this->route('book')?->id,
            'annee' => 'required|integer',
            'resume' => 'nullable|string',
            'nb_pages' => 'required|integer',
            'etat' => 'required|string',
            'author_id' => 'required|exists:authors,id',
            'genres' => 'nullable|array',
        ];
    }
}
