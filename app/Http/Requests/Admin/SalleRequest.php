<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SalleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    public function rules(): array
    {
        $salle = $this->route('salle');

        return [
            'nom' => ['required', 'string', 'max:150', Rule::unique('salles', 'nom')->ignore($salle?->id)],
            'capacite' => ['required', 'integer', 'min:0', 'max:100000'],
            'batiment' => ['nullable', 'string', 'max:150'],
        ];
    }

    public function attributes(): array
    {
        return [
            'nom' => 'nom',
            'capacite' => 'capacité',
            'batiment' => 'bâtiment',
        ];
    }
}
