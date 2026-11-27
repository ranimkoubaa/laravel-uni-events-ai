<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TicketTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    protected function prepareForValidation(): void
    {
        if (blank($this->input('slug')) && $this->filled('name')) {
            $this->merge(['slug' => Str::slug($this->input('name'))]);
        }

        $features = $this->input('features');

        if (is_string($features)) {
            $this->merge([
                'features' => array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $features)))),
            ]);
        }

        $this->merge([
            'is_active' => $this->boolean('is_active'),
            'is_featured' => $this->boolean('is_featured'),
        ]);
    }

    public function rules(): array
    {
        $ticket = $this->route('ticket');

        return [
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['required', 'string', 'max:150', 'alpha_dash', Rule::unique('ticket_types', 'slug')->ignore($ticket?->id)],
            'price' => ['required', 'numeric', 'min:0', 'max:99999'],
            'description' => ['nullable', 'string', 'max:255'],
            'features' => ['nullable', 'array'],
            'features.*' => ['string', 'max:200'],
            'max_people' => ['required', 'integer', 'min:1', 'max:100'],
            'is_active' => ['boolean'],
            'is_featured' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nom',
            'slug' => 'lien',
            'price' => 'prix',
            'description' => 'description',
            'features' => 'avantages',
            'max_people' => 'participants max.',
            'sort_order' => 'ordre',
        ];
    }
}
