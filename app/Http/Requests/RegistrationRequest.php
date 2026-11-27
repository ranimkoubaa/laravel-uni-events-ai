<?php

namespace App\Http\Requests;

use App\Models\Event;
use App\Models\TicketType;
use Illuminate\Foundation\Http\FormRequest;

class RegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'event_id' => ['required', 'integer', 'exists:events,id'],
            'ticket_type_id' => ['required', 'integer', 'exists:ticket_types,id'],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+\s().-]{6,30}$/'],
            'institution' => ['nullable', 'string', 'max:150'],
            'study_level' => ['nullable', 'string', 'max:100'],
            'participants_count' => ['required', 'integer', 'min:1', 'max:30'],
            'message' => ['nullable', 'string', 'max:1000'],
            'terms' => ['accepted'],
        ];
    }

    public function attributes(): array
    {
        return [
            'event_id' => 'événement',
            'ticket_type_id' => 'formule',
            'first_name' => 'prénom',
            'last_name' => 'nom',
            'email' => 'adresse e-mail',
            'phone' => 'téléphone',
            'institution' => 'établissement',
            'study_level' => 'niveau',
            'participants_count' => 'participants',
            'message' => 'message',
            'terms' => 'conditions',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $event = Event::find($this->input('event_id'));

            if (! $event || ! $event->canRegister()) {
                $validator->errors()->add('event_id', 'Inscriptions fermées.');

                return;
            }

            $ticket = TicketType::find($this->input('ticket_type_id'));

            if (! $ticket || ! $ticket->is_active) {
                $validator->errors()->add('ticket_type_id', 'Formule indisponible.');

                return;
            }

            $participants = (int) $this->input('participants_count', 1);

            if ($participants > $ticket->max_people) {
                $validator->errors()->add(
                    'participants_count',
                    "{$ticket->name} : {$ticket->max_people} participant(s) max."
                );
            }

            if ($participants > $event->remainingSeats()) {
                $validator->errors()->add(
                    'participants_count',
                    'Plus que '.$event->remainingSeats().' place(s).'
                );
            }

            $alreadyRegistered = $event->registrations()
                ->where('email', $this->input('email'))
                ->where('status', '!=', 'cancelled')
                ->exists();

            if ($alreadyRegistered) {
                $validator->errors()->add('email', 'Déjà inscrit à cet événement.');
            }
        });
    }
}
