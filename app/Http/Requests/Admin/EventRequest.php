<?php

namespace App\Http\Requests\Admin;

use App\Models\Event;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null
            && ($this->user()->isAdmin() || $this->user()->isOrganizer());
    }

    protected function prepareForValidation(): void
    {
        if (blank($this->input('slug')) && $this->filled('title')) {
            $this->merge(['slug' => Str::slug($this->input('title')).'-'.Str::lower(Str::random(4))]);
        }

        $this->merge([
            'is_free' => $this->boolean('is_free'),
            'is_featured' => $this->boolean('is_featured'),
            'registration_open' => $this->boolean('registration_open'),
        ]);
    }

    public function rules(): array
    {
        $event = $this->route('event');

        return [
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['required', 'string', 'max:200', 'alpha_dash', Rule::unique('events', 'slug')->ignore($event?->id)],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'location' => ['required', 'string', 'max:180'],
            'address' => ['nullable', 'string', 'max:180'],
            'city' => ['required', 'string', 'max:100'],
            'capacity' => ['required', 'integer', 'min:1', 'max:100000'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999'],
            'is_free' => ['boolean'],
            'status' => ['required', Rule::in(array_keys(Event::STATUSES))],
            'is_featured' => ['boolean'],
            'registration_open' => ['boolean'],
            'organizer' => ['nullable', 'string', 'max:180'],
            'salle_id' => ['nullable', 'integer', 'exists:salles,id'],
            'organisateur_id' => ['nullable', 'integer', 'exists:users,id'],
            'superviseur_id' => ['nullable', 'integer', 'exists:users,id'],
            'speakers' => ['nullable', 'array'],
            'speakers.*' => ['integer', 'exists:speakers,id'],
            'remove_image' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'titre',
            'slug' => 'lien',
            'category_id' => 'catégorie',
            'excerpt' => 'résumé',
            'description' => 'description',
            'image_file' => 'image',
            'start_date' => 'début',
            'end_date' => 'fin',
            'location' => 'lieu',
            'address' => 'adresse',
            'city' => 'ville',
            'capacity' => 'capacité',
            'price' => 'prix',
            'status' => 'statut',
            'organizer' => 'organisateur',
            'salle_id' => 'salle',
            'organisateur_id' => 'organisateur',
            'superviseur_id' => 'superviseur',
            'speakers' => 'intervenants',
        ];
    }
}
