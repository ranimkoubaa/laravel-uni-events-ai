<?php

namespace App\Services\Agent;

use App\Models\Badge;
use App\Models\Certificat;
use App\Models\Event;
use App\Models\Registration;
use App\Models\TicketType;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class EventAgentToolbox
{
    /**
     * Exécute un outil nommé avec les arguments fournis par le modèle.
     *
     * @param  array<string, mixed>  $arguments
     * @return array<string, mixed>
     */
    public function execute(string $toolName, array $arguments, ?User $user = null): array
    {
        return match ($toolName) {
            'search_events' => $this->searchEvents($arguments, $user),
            'get_event_details' => $this->getEventDetails($arguments, $user),
            'check_event_availability' => $this->checkEventAvailability($arguments),
            'list_ticket_types' => $this->listTicketTypes(),
            'get_registration_status' => $this->getRegistrationStatus($arguments, $user),
            'create_registration' => $this->createRegistration($arguments, $user),
            'cancel_registration' => $this->cancelRegistration($arguments, $user),
            'get_event_stats' => $this->getEventStats($arguments, $user),
            default => [
                'ok' => false,
                'error' => "Outil inconnu : {$toolName}.",
            ],
        };
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    protected function searchEvents(array $args, ?User $user): array
    {
        $rawPeriod = $args['period'] ?? 'upcoming';
        $period = in_array($rawPeriod, ['upcoming', 'past', 'all'], true)
            ? (string) $rawPeriod
            : 'upcoming';
        $limit = max(1, min(20, (int) ($args['limit'] ?? 8)));
        $includeUnpublished = (bool) ($args['include_unpublished'] ?? false) && $this->isStaff($user);

        $query = Event::query()->with(['category', 'salle'])->withRegistrationStats();

        if ($includeUnpublished && $user !== null) {
            $query->managedBy($user);
            if ($period === 'upcoming') {
                $query->upcoming();
            } elseif ($period === 'past') {
                $query->past();
            } else {
                $query->orderBy('start_date');
            }
        } else {
            if ($period === 'past') {
                $query->visibleOnFront()->past();
            } elseif ($period === 'all') {
                $query->visibleOnFront()->orderBy('start_date');
            } else {
                $query->published()->upcoming();
            }
        }

        if (! empty($args['query']) && is_string($args['query'])) {
            $search = trim($args['query']);
            $query->where(function (Builder $q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%");
            });
        }

        if (! empty($args['category_slug']) && is_string($args['category_slug'])) {
            $categorySlug = trim($args['category_slug']);
            $query->whereHas('category', fn (Builder $q) => $q->where('slug', $categorySlug));
        }

        if (! empty($args['city']) && is_string($args['city'])) {
            $city = trim($args['city']);
            $query->where('city', 'like', "%{$city}%");
        }

        if (array_key_exists('is_free', $args) && is_bool($args['is_free'])) {
            $query->where('is_free', $args['is_free']);
        }

        $events = $query->limit($limit)->get();

        return [
            'ok' => true,
            'count' => $events->count(),
            'events' => $events->map(fn (Event $event): array => $this->formatEventSummary($event))->values()->all(),
        ];
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    protected function getEventDetails(array $args, ?User $user): array
    {
        $event = $this->resolveEvent($args, ['category', 'salle', 'speakers', 'sessions.speaker']);

        if ($event === null) {
            return [
                'ok' => false,
                'error' => 'Événement introuvable. Fournissez un event_id ou un slug valide.',
            ];
        }

        $isPubliclyVisible = in_array($event->status, ['published', 'completed'], true);

        if (! $isPubliclyVisible && ! $event->isManagedBy($user)) {
            return [
                'ok' => false,
                'error' => 'Cet événement n\'est pas accessible.',
            ];
        }

        return [
            'ok' => true,
            'event' => array_merge($this->formatEventSummary($event), [
                'excerpt' => $event->excerpt,
                'description' => $event->description,
                'address' => $event->address,
                'organizer' => $event->organizer,
                'speakers' => $event->speakers->map(fn ($speaker): array => [
                    'id' => $speaker->id,
                    'name' => $speaker->name,
                    'role' => $speaker->pivot->role ?? $speaker->role,
                    'organization' => $speaker->organization,
                ])->values()->all(),
                'sessions' => $event->sessions->map(fn ($session): array => [
                    'id' => $session->id,
                    'title' => $session->title,
                    'starts_at' => $session->starts_at?->toIso8601String(),
                    'ends_at' => $session->ends_at?->toIso8601String(),
                    'time_label' => $session->time_label,
                    'room' => $session->room,
                    'speaker' => $session->speaker?->name,
                ])->values()->all(),
            ]),
        ];
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    protected function checkEventAvailability(array $args): array
    {
        $event = $this->resolveEvent($args, ['category', 'salle']);

        if ($event === null) {
            return [
                'ok' => false,
                'error' => 'Événement introuvable. Fournissez un event_id ou un slug valide.',
            ];
        }

        $participants = max(1, (int) ($args['participants_count'] ?? 1));

        if ($participants > 30) {
            return [
                'ok' => false,
                'error' => 'Le nombre de participants par inscription ne peut pas dépasser 30.',
            ];
        }

        $remainingSeats = $event->remainingSeats();
        $canRegister = $event->canRegister();

        $reasons = [];
        if ($event->status !== 'published') {
            $reasons[] = "Statut actuel : {$event->status_label}.";
        }
        if (! $event->registration_open) {
            $reasons[] = 'Les inscriptions sont fermées pour cet événement.';
        }
        if ($event->isPast()) {
            $reasons[] = 'Cet événement est déjà passé.';
        }
        if ($remainingSeats < $participants) {
            $reasons[] = "Places insuffisantes : {$remainingSeats} place(s) restante(s) pour {$participants} demandée(s).";
        }

        $ticket = $this->resolveTicketType($args);
        $ticketCheck = null;

        if ($ticket !== null) {
            $ticketEligible = $ticket->is_active && $participants <= $ticket->max_people;
            if (! $ticket->is_active) {
                $reasons[] = "La formule « {$ticket->name} » n'est pas active.";
            } elseif ($participants > $ticket->max_people) {
                $reasons[] = "{$ticket->name} autorise au maximum {$ticket->max_people} participant(s).";
            }

            $ticketCheck = [
                'id' => $ticket->id,
                'slug' => $ticket->slug,
                'name' => $ticket->name,
                'unit_price' => (float) $ticket->price,
                'total_amount' => round((float) $ticket->price * $participants, 2),
                'max_people' => $ticket->max_people,
                'is_active' => $ticket->is_active,
                'eligible' => $ticketEligible,
            ];
        }

        return [
            'ok' => true,
            'event' => [
                'id' => $event->id,
                'slug' => $event->slug,
                'title' => $event->title,
                'capacity' => $event->capacity,
                'registered_people_count' => $event->registeredPeopleCount(),
                'remaining_seats' => $remainingSeats,
                'can_register' => $canRegister && empty($reasons),
            ],
            'requested_participants' => $participants,
            'ticket_check' => $ticketCheck,
            'blocking_reasons' => $reasons,
            'available_ticket_types' => TicketType::active()->get()->map(fn (TicketType $t): array => [
                'id' => $t->id,
                'slug' => $t->slug,
                'name' => $t->name,
                'price' => (float) $t->price,
                'formatted_price' => $t->formatted_price,
                'max_people' => $t->max_people,
            ])->values()->all(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function listTicketTypes(): array
    {
        $tickets = TicketType::active()->get();

        return [
            'ok' => true,
            'count' => $tickets->count(),
            'ticket_types' => $tickets->map(fn (TicketType $ticket): array => [
                'id' => $ticket->id,
                'slug' => $ticket->slug,
                'name' => $ticket->name,
                'price' => (float) $ticket->price,
                'formatted_price' => $ticket->formatted_price,
                'max_people' => $ticket->max_people,
                'description' => $ticket->description,
                'features' => $ticket->features ?? [],
                'is_featured' => $ticket->is_featured,
            ])->values()->all(),
        ];
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    protected function getRegistrationStatus(array $args, ?User $user): array
    {
        $reference = isset($args['reference']) && is_string($args['reference']) ? trim($args['reference']) : null;
        $email = isset($args['email']) && is_string($args['email']) ? strtolower(trim($args['email'])) : null;

        if ($this->isStaff($user) && $user !== null) {
            if ($reference === null && $email === null) {
                return [
                    'ok' => false,
                    'error' => 'Fournissez une référence ou une adresse e-mail pour rechercher une inscription.',
                ];
            }

            $registrations = Registration::query()
                ->visibleTo($user)
                ->with(['event', 'ticketType', 'badge', 'certificat'])
                ->when($reference !== null, fn (Builder $q) => $q->where('reference', $reference))
                ->when($email !== null, fn (Builder $q) => $q->where('email', $email))
                ->latest()
                ->limit(10)
                ->get();

            return [
                'ok' => true,
                'count' => $registrations->count(),
                'registrations' => $registrations->map(fn (Registration $r): array => $this->formatRegistration($r))->values()->all(),
            ];
        }

        if ($user !== null) {
            $registrations = Registration::query()
                ->forParticipant($user)
                ->with(['event', 'ticketType', 'badge', 'certificat'])
                ->when($reference !== null, fn (Builder $q) => $q->where('reference', $reference))
                ->latest()
                ->limit(10)
                ->get();

            return [
                'ok' => true,
                'count' => $registrations->count(),
                'registrations' => $registrations->map(fn (Registration $r): array => $this->formatRegistration($r))->values()->all(),
            ];
        }

        if (blank($reference) || blank($email)) {
            return [
                'ok' => false,
                'error' => 'Pour consulter une inscription en tant que visiteur, la référence et l\'adresse e-mail sont obligatoires.',
            ];
        }

        $registration = Registration::query()
            ->with(['event', 'ticketType', 'badge', 'certificat'])
            ->where('reference', $reference)
            ->where('email', $email)
            ->first();

        if ($registration === null) {
            return [
                'ok' => false,
                'error' => 'Aucune inscription trouvée pour cette référence et cette adresse e-mail.',
            ];
        }

        return [
            'ok' => true,
            'count' => 1,
            'registrations' => [$this->formatRegistration($registration)],
        ];
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    protected function createRegistration(array $args, ?User $user): array
    {
        $event = $this->resolveEvent([
            'event_id' => $args['event_id'] ?? null,
            'slug' => $args['event_slug'] ?? ($args['slug'] ?? null),
        ]);

        if ($event === null) {
            return [
                'ok' => false,
                'error' => 'Événement introuvable. Précisez event_id ou event_slug.',
            ];
        }

        $ticket = $this->resolveTicketType([
            'ticket_type_id' => $args['ticket_type_id'] ?? null,
            'ticket_slug' => $args['ticket_slug'] ?? null,
        ]);

        if ($ticket === null) {
            return [
                'ok' => false,
                'error' => 'Formule de billet introuvable. Précisez ticket_type_id ou ticket_slug.',
                'available_ticket_types' => TicketType::active()->get(['id', 'slug', 'name', 'price', 'max_people'])->toArray(),
            ];
        }

        $payload = [
            'first_name' => $args['first_name'] ?? null,
            'last_name' => $args['last_name'] ?? null,
            'email' => isset($args['email']) && is_string($args['email']) ? strtolower(trim($args['email'])) : null,
            'phone' => $args['phone'] ?? null,
            'institution' => $args['institution'] ?? null,
            'study_level' => $args['study_level'] ?? null,
            'participants_count' => $args['participants_count'] ?? 1,
            'message' => $args['message'] ?? null,
            'accept_terms' => $args['accept_terms'] ?? false,
        ];

        $validator = Validator::make($payload, [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+\s().-]{6,30}$/'],
            'institution' => ['nullable', 'string', 'max:150'],
            'study_level' => ['nullable', 'string', 'max:100'],
            'participants_count' => ['required', 'integer', 'min:1', 'max:30'],
            'message' => ['nullable', 'string', 'max:1000'],
            'accept_terms' => ['accepted'],
        ]);

        if ($validator->fails()) {
            return [
                'ok' => false,
                'error' => 'Paramètres d\'inscription invalides ou incomplets.',
                'validation_errors' => $validator->errors()->toArray(),
            ];
        }

        $data = $validator->validated();
        $participants = max(1, (int) $data['participants_count']);

        return DB::transaction(function () use ($event, $ticket, $data, $participants, $user): array {
            /** @var Event $lockedEvent */
            $lockedEvent = Event::query()->whereKey($event->id)->lockForUpdate()->firstOrFail();

            if (! $lockedEvent->canRegister()) {
                return [
                    'ok' => false,
                    'error' => 'Les inscriptions sont fermées pour cet événement.',
                ];
            }

            if (! $ticket->is_active) {
                return [
                    'ok' => false,
                    'error' => "La formule « {$ticket->name} » est indisponible.",
                ];
            }

            if ($participants > $ticket->max_people) {
                return [
                    'ok' => false,
                    'error' => "{$ticket->name} : {$ticket->max_people} participant(s) maximum.",
                ];
            }

            $remainingSeats = $lockedEvent->remainingSeats();
            if ($participants > $remainingSeats) {
                return [
                    'ok' => false,
                    'error' => "Il ne reste plus que {$remainingSeats} place(s) disponible(s).",
                ];
            }

            $alreadyRegistered = $lockedEvent->registrations()
                ->where('email', $data['email'])
                ->where('status', '!=', 'cancelled')
                ->exists();

            if ($alreadyRegistered) {
                return [
                    'ok' => false,
                    'error' => 'Cette adresse e-mail est déjà inscrite à cet événement.',
                ];
            }

            $amount = round((float) $ticket->price * $participants, 2);

            $registration = Registration::query()
                ->where('event_id', $lockedEvent->id)
                ->where('email', $data['email'])
                ->where('status', 'cancelled')
                ->first();

            $attributes = [
                'event_id' => $lockedEvent->id,
                'ticket_type_id' => $ticket->id,
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'institution' => $data['institution'] ?? null,
                'study_level' => $data['study_level'] ?? null,
                'participants_count' => $participants,
                'amount' => $amount,
                'status' => $amount > 0 ? 'pending' : 'confirmed',
                'payment_status' => $amount > 0 ? 'pending' : 'paid',
                'message' => $data['message'] ?? null,
            ];

            if ($user !== null && $user->isParticipant()) {
                $attributes['user_id'] = $user->id;
            }

            if ($registration !== null) {
                $registration->update($attributes);
            } else {
                $registration = Registration::create($attributes);
            }

            if ($registration->status === 'confirmed') {
                Badge::genererPour($registration);
            }

            $registration->load(['event', 'ticketType', 'badge']);

            return [
                'ok' => true,
                'message' => 'Inscription enregistrée avec succès.',
                'registration' => $this->formatRegistration($registration),
            ];
        });
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    protected function cancelRegistration(array $args, ?User $user): array
    {
        $reference = isset($args['reference']) && is_string($args['reference']) ? trim($args['reference']) : null;
        $email = isset($args['email']) && is_string($args['email']) ? strtolower(trim($args['email'])) : null;

        if (blank($reference)) {
            return [
                'ok' => false,
                'error' => 'La référence d\'inscription est obligatoire.',
            ];
        }

        $registration = Registration::query()
            ->with(['event', 'ticketType', 'badge', 'certificat'])
            ->where('reference', $reference)
            ->first();

        if ($registration === null) {
            return [
                'ok' => false,
                'error' => "Aucune inscription trouvée avec la référence {$reference}.",
            ];
        }

        $authorized = false;
        if ($user !== null && ($registration->isManagedBy($user) || $registration->belongsToUser($user))) {
            $authorized = true;
        } elseif ($email !== null && strtolower((string) $registration->email) === $email) {
            $authorized = true;
        }

        if (! $authorized) {
            return [
                'ok' => false,
                'error' => 'Accès refusé. Fournissez l\'e-mail associé ou connectez-vous avec le compte propriétaire.',
            ];
        }

        if ($registration->status === 'cancelled') {
            return [
                'ok' => false,
                'error' => 'Cette inscription est déjà annulée.',
            ];
        }

        if ($registration->event !== null && $registration->event->isPast()) {
            return [
                'ok' => false,
                'error' => 'Impossible d\'annuler une inscription pour un événement déjà passé.',
            ];
        }

        $updates = ['status' => 'cancelled'];
        if (! $registration->isFree() && $registration->payment_status === 'paid') {
            $updates['payment_status'] = 'refunded';
        }

        $registration->update($updates);
        $registration->refresh();

        return [
            'ok' => true,
            'message' => "L'inscription {$registration->reference} a été annulée.",
            'registration' => $this->formatRegistration($registration),
        ];
    }

    /**
     * @param  array<string, mixed>  $args
     * @return array<string, mixed>
     */
    protected function getEventStats(array $args, ?User $user): array
    {
        if (! $this->isStaff($user) || $user === null) {
            return [
                'ok' => false,
                'error' => 'Accès refusé : les statistiques sont réservées aux administrateurs et organisateurs.',
            ];
        }

        if (! empty($args['event_id']) || ! empty($args['slug'])) {
            $event = $this->resolveEvent($args, ['category', 'salle']);

            if ($event === null || ! $event->isManagedBy($user)) {
                return [
                    'ok' => false,
                    'error' => 'Événement introuvable ou non géré par votre compte.',
                ];
            }

            $stats = $event->registrations()->selectRaw(
                "COUNT(*) as total_registrations,
                 SUM(CASE WHEN status <> 'cancelled' THEN 1 ELSE 0 END) as active_registrations,
                 SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) as confirmed_registrations,
                 SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_registrations,
                 SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_registrations,
                 COALESCE(SUM(CASE WHEN status <> 'cancelled' THEN participants_count ELSE 0 END), 0) as participants_count,
                 SUM(CASE WHEN status <> 'cancelled' AND checked_in_at IS NOT NULL THEN 1 ELSE 0 END) as checked_in_count,
                 COALESCE(SUM(CASE WHEN payment_status = 'paid' THEN amount ELSE 0 END), 0) as paid_revenue_dt",
            )->first();

            return [
                'ok' => true,
                'scope' => 'event',
                'event' => $this->formatEventSummary($event),
                'stats' => [
                    'total_registrations' => (int) ($stats->total_registrations ?? 0),
                    'active_registrations' => (int) ($stats->active_registrations ?? 0),
                    'confirmed_registrations' => (int) ($stats->confirmed_registrations ?? 0),
                    'pending_registrations' => (int) ($stats->pending_registrations ?? 0),
                    'cancelled_registrations' => (int) ($stats->cancelled_registrations ?? 0),
                    'participants_count' => (int) ($stats->participants_count ?? 0),
                    'checked_in_count' => (int) ($stats->checked_in_count ?? 0),
                    'paid_revenue_dt' => round((float) ($stats->paid_revenue_dt ?? 0), 2),
                ],
            ];
        }

        $eventStats = Event::query()
            ->managedBy($user)
            ->selectRaw(
                'COUNT(*) as total_events,
                 SUM(CASE WHEN status = ? AND start_date >= ? THEN 1 ELSE 0 END) as upcoming_events',
                ['published', now()],
            )
            ->first();

        $registrationStats = Registration::query()
            ->visibleTo($user)
            ->selectRaw(
                "COUNT(*) as total_registrations,
                 SUM(CASE WHEN status <> 'cancelled' THEN 1 ELSE 0 END) as active_registrations,
                 SUM(CASE WHEN status <> 'cancelled' THEN participants_count ELSE 0 END) as participants,
                 SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_registrations,
                 SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) as confirmed_registrations,
                 SUM(CASE WHEN checked_in_at IS NOT NULL THEN 1 ELSE 0 END) as checked_in,
                 COALESCE(SUM(CASE WHEN payment_status = 'paid' THEN amount ELSE 0 END), 0) as paid_revenue_dt",
            )
            ->first();

        return [
            'ok' => true,
            'scope' => $user->isAdmin() ? 'global' : 'organizer',
            'stats' => [
                'events' => (int) ($eventStats->total_events ?? 0),
                'upcoming_events' => (int) ($eventStats->upcoming_events ?? 0),
                'active_registrations' => (int) ($registrationStats->active_registrations ?? 0),
                'participants' => (int) ($registrationStats->participants ?? 0),
                'pending_registrations' => (int) ($registrationStats->pending_registrations ?? 0),
                'confirmed_registrations' => (int) ($registrationStats->confirmed_registrations ?? 0),
                'checked_in' => (int) ($registrationStats->checked_in ?? 0),
                'badges' => Badge::whereHas('registration.event', fn (Builder $q) => $q->managedBy($user))->count(),
                'certificats' => Certificat::whereHas('registration.event', fn (Builder $q) => $q->managedBy($user))->count(),
                'paid_revenue_dt' => round((float) ($registrationStats->paid_revenue_dt ?? 0), 2),
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $args
     * @param  list<string>  $with
     */
    protected function resolveEvent(array $args, array $with = []): ?Event
    {
        $query = Event::query()->with($with)->withRegistrationStats();

        if (! empty($args['event_id']) && is_numeric($args['event_id'])) {
            return $query->find((int) $args['event_id']);
        }

        if (! empty($args['slug']) && is_string($args['slug'])) {
            return $query->where('slug', trim($args['slug']))->first();
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $args
     */
    protected function resolveTicketType(array $args): ?TicketType
    {
        if (! empty($args['ticket_type_id']) && is_numeric($args['ticket_type_id'])) {
            return TicketType::find((int) $args['ticket_type_id']);
        }

        if (! empty($args['ticket_slug']) && is_string($args['ticket_slug'])) {
            return TicketType::where('slug', trim($args['ticket_slug']))->first();
        }

        return null;
    }

    protected function isStaff(?User $user): bool
    {
        return $user !== null && ($user->isAdmin() || $user->isOrganizer());
    }

    /**
     * @return array<string, mixed>
     */
    protected function formatEventSummary(Event $event): array
    {
        return [
            'id' => $event->id,
            'slug' => $event->slug,
            'title' => $event->title,
            'status' => $event->status,
            'status_label' => $event->status_label,
            'category' => $event->category?->name,
            'start_date' => $event->start_date?->toIso8601String(),
            'end_date' => $event->end_date?->toIso8601String(),
            'date_label' => $event->date_label,
            'time_label' => $event->time_label,
            'location' => $event->location,
            'city' => $event->city,
            'salle' => $event->salle?->nom,
            'capacity' => $event->capacity,
            'registered_people_count' => $event->registeredPeopleCount(),
            'remaining_seats' => $event->remainingSeats(),
            'is_full' => $event->isFull(),
            'registration_open' => $event->registration_open,
            'can_register' => $event->canRegister(),
            'is_free' => $event->is_free,
            'price' => (float) $event->price,
            'url' => route('events.show', $event),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function formatRegistration(Registration $registration): array
    {
        return [
            'reference' => $registration->reference,
            'full_name' => $registration->full_name,
            'email' => $registration->email,
            'status' => $registration->status,
            'status_label' => $registration->status_label,
            'payment_status' => $registration->payment_status,
            'payment_label' => $registration->payment_label,
            'amount' => (float) $registration->amount,
            'amount_label' => $registration->amount_label,
            'participants_count' => $registration->participants_count,
            'checked_in_at' => $registration->checked_in_at?->toIso8601String(),
            'can_get_certificate' => $registration->canGetCertificate(),
            'badge_qr_code' => $registration->badge?->qr_code,
            'event' => $registration->event ? [
                'id' => $registration->event->id,
                'slug' => $registration->event->slug,
                'title' => $registration->event->title,
                'date_label' => $registration->event->date_label,
                'location' => $registration->event->location,
            ] : null,
            'ticket_type' => $registration->ticketType ? [
                'id' => $registration->ticketType->id,
                'name' => $registration->ticketType->name,
            ] : null,
        ];
    }
}
