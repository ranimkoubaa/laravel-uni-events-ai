@extends('layouts.app')

@section('title', 'Inscription à un événement - IIT Events')
@section('meta_description', 'Inscription en ligne aux événements de l\'IIT Sfax.')

@section('content')
    @include('layouts.partials.breadcrumb', [
        'title' => 'Inscription',
        'parentTitle' => 'Événements',
        'parentUrl' => route('events.index'),
        'current' => 'Formulaire d\'inscription',
    ])

    <section class="iit-section">
        <div class="container">

            @if ($events->isEmpty())
                <div class="iit-empty">
                    <i class="fa fa-calendar-times-o"></i>
                    <h4>Aucune inscription ouverte</h4>
                    <p>Les inscriptions sont fermées. Revenez bientôt.</p>
                    <a href="{{ route('events.index') }}" class="primary-btn" style="margin-top:15px;">
                        Voir les événements
                    </a>
                </div>
            @else
                <div class="row">
                    <div class="col-lg-8">
                        <form action="{{ route('registrations.store') }}" method="POST" class="iit-form" id="registration-form">
                            @csrf

                            <div class="iit-content-card">
                                <h3>1. Choisissez votre événement</h3>

                                <div class="iit-form-group">
                                    <label for="event_id">Événement <span style="color:#b3261e;">*</span></label>
                                    <select name="event_id" id="event_id"
                                        class="form-control @error('event_id') is-invalid @enderror" required>
                                        @foreach ($events as $event)
                                            <option value="{{ $event->id }}"
                                                data-slug="{{ $event->slug }}"
                                                data-title="{{ $event->title }}"
                                                data-date="{{ $event->date_label }}"
                                                data-location="{{ $event->location }}"
                                                data-seats="{{ $event->remainingSeats() }}"
                                                {{ (string) old('event_id', $selectedEvent?->id) === (string) $event->id ? 'selected' : '' }}>
                                                {{ $event->title }} — {{ $event->date_label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('event_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>

                                <div class="iit-alert iit-alert-info" id="event-info" style="margin-bottom:0;">
                                    <i class="fa fa-info-circle"></i>
                                    <span id="event-info-text">
                                        {{ $selectedEvent?->date_label }} — {{ $selectedEvent?->location }}
                                    </span>
                                </div>
                            </div>

                            <div class="iit-content-card">
                                <h3>2. Choisissez votre formule</h3>

                                @foreach ($ticketTypes as $ticket)
                                    <label class="iit-ticket-option {{ (string) old('ticket_type_id', $ticketTypes->first()?->id) === (string) $ticket->id ? 'is-selected' : '' }}">
                                        <input type="radio" name="ticket_type_id" value="{{ $ticket->id }}"
                                            data-price="{{ (float) $ticket->price }}"
                                            data-max="{{ $ticket->max_people }}"
                                            data-name="{{ $ticket->name }}"
                                            {{ (string) old('ticket_type_id', $ticketTypes->first()?->id) === (string) $ticket->id ? 'checked' : '' }}>
                                        <span class="ticket-price">{{ $ticket->formatted_price }}</span>
                                        <strong>{{ $ticket->name }}</strong>
                                        <span>
                                            {{ $ticket->description }}
                                            @if ($ticket->max_people > 1)
                                                — jusqu'à {{ $ticket->max_people }} participants
                                            @endif
                                        </span>
                                    </label>
                                @endforeach

                                @error('ticket_type_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>

                            <div class="iit-content-card">
                                <h3>3. Vos informations</h3>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="iit-form-group">
                                            <label for="first_name">Prénom <span style="color:#b3261e;">*</span></label>
                                            <input type="text" id="first_name" name="first_name"
                                                class="form-control @error('first_name') is-invalid @enderror"
                                                value="{{ old('first_name') }}" required>
                                            @error('first_name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="iit-form-group">
                                            <label for="last_name">Nom <span style="color:#b3261e;">*</span></label>
                                            <input type="text" id="last_name" name="last_name"
                                                class="form-control @error('last_name') is-invalid @enderror"
                                                value="{{ old('last_name') }}" required>
                                            @error('last_name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="iit-form-group">
                                            <label for="email">Adresse e-mail <span style="color:#b3261e;">*</span></label>
                                            <input type="email" id="email" name="email"
                                                class="form-control @error('email') is-invalid @enderror"
                                                value="{{ old('email') }}" required>
                                            @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="iit-form-group">
                                            <label for="phone">Téléphone <span style="color:#b3261e;">*</span></label>
                                            <input type="text" id="phone" name="phone"
                                                class="form-control @error('phone') is-invalid @enderror"
                                                value="{{ old('phone') }}" placeholder="+216 ..." required>
                                            @error('phone')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="iit-form-group">
                                            <label for="institution">Établissement</label>
                                            <input type="text" id="institution" name="institution"
                                                class="form-control @error('institution') is-invalid @enderror"
                                                value="{{ old('institution') }}" placeholder="IIT Sfax">
                                            @error('institution')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="iit-form-group">
                                            <label for="study_level">Niveau d'études</label>
                                            <input type="text" id="study_level" name="study_level"
                                                class="form-control @error('study_level') is-invalid @enderror"
                                                value="{{ old('study_level') }}" placeholder="2e année Ingénierie">
                                            @error('study_level')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="iit-form-group">
                                            <label for="participants_count">Nombre de participants <span style="color:#b3261e;">*</span></label>
                                            <input type="number" id="participants_count" name="participants_count"
                                                class="form-control @error('participants_count') is-invalid @enderror"
                                                value="{{ old('participants_count', 1) }}" min="1" max="30" required>
                                            <span class="iit-help" id="participants-help">1 participant.</span>
                                            @error('participants_count')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="iit-form-group">
                                            <label for="message">Message ou besoins particuliers</label>
                                            <textarea id="message" name="message" rows="4"
                                                class="form-control @error('message') is-invalid @enderror"
                                                placeholder="Allergies, accessibilité, question...">{{ old('message') }}</textarea>
                                            @error('message')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="iit-form-group">
                                            <div class="admin-check">
                                                <input type="checkbox" id="terms" name="terms" value="1"
                                                    {{ old('terms') ? 'checked' : '' }} required>
                                                <label for="terms" style="font-weight:500;margin:0;">
                                                    J'accepte les conditions d'inscription et la confidentialité.
                                                    <span style="color:#b3261e;">*</span>
                                                </label>
                                            </div>
                                            @error('terms')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                        </div>
                                    </div>
                                </div>

                                <button type="submit" class="primary-btn">
                                    <i class="fa fa-check"></i> Confirmer mon inscription
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="col-lg-4">
                        <div class="iit-summary" style="position:sticky;top:100px;">
                            <h4>Récapitulatif</h4>
                            <ul>
                                <li>
                                    <span>Événement</span>
                                    <strong id="summary-event" style="text-align:right;max-width:60%;">
                                        {{ $selectedEvent?->title ?? '—' }}
                                    </strong>
                                </li>
                                <li>
                                    <span>Formule</span>
                                    <strong id="summary-ticket" style="text-align:right;">
                                        {{ $ticketTypes->first()?->name ?? '—' }}
                                    </strong>
                                </li>
                                <li>
                                    <span>Participants</span>
                                    <strong id="summary-participants">1</strong>
                                </li>
                                <li>
                                    <span>Places restantes</span>
                                    <strong id="summary-seats">
                                        {{ $selectedEvent?->remainingSeats() ?? '—' }}
                                    </strong>
                                </li>
                            </ul>

                            <div class="summary-total d-flex justify-content-between align-items-center">
                                <span>Total à payer</span>
                                <span id="summary-total">
                                    {{ $ticketTypes->first()?->formatted_price ?? 'Gratuit' }}
                                </span>
                            </div>

                            <p class="iit-small" style="color:rgba(255,255,255,.6);margin:16px 0 0;">
                                <i class="fa fa-info-circle"></i>
                                Paiement sur place ou selon les indications reçues.
                            </p>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </section>
@endsection

@push('scripts')
    <script>
        (function () {
            var form = document.getElementById('registration-form');

            if (!form) {
                return;
            }

            var eventSelect = document.getElementById('event_id');
            var participants = document.getElementById('participants_count');
            var participantsHelp = document.getElementById('participants-help');
            var summary = {
                event: document.getElementById('summary-event'),
                ticket: document.getElementById('summary-ticket'),
                participants: document.getElementById('summary-participants'),
                seats: document.getElementById('summary-seats'),
                total: document.getElementById('summary-total'),
                info: document.getElementById('event-info-text')
            };

            function selectedTicket() {
                return form.querySelector('input[name="ticket_type_id"]:checked');
            }

            function update() {
                var ticket = selectedTicket();
                var max = ticket ? parseInt(ticket.dataset.max, 10) : 1;
                var count = parseInt(participants.value, 10);

                if (!count || count < 1) {
                    count = 1;
                }

                if (count > max) {
                    count = max;
                }

                participants.value = count;
                participants.max = max;

                if (participantsHelp) {
                    participantsHelp.textContent = 'Maximum ' + max + ' participant(s) pour cette formule.';
                }

                form.querySelectorAll('.iit-ticket-option').forEach(function (option) {
                    option.classList.toggle('is-selected', option.querySelector('input').checked);
                });

                var price = ticket ? parseFloat(ticket.dataset.price) : 0;
                var total = price * count;

                if (summary.event && eventSelect) {
                    var option = eventSelect.options[eventSelect.selectedIndex];
                    summary.event.textContent = option ? option.dataset.title : '—';

                    if (summary.seats && option) {
                        summary.seats.textContent = option.dataset.seats + ' place(s)';
                    }

                    if (summary.info && option) {
                        summary.info.textContent = option.dataset.date + ' — ' + option.dataset.location;
                    }
                }

                if (summary.ticket) {
                    summary.ticket.textContent = ticket ? ticket.dataset.name : '—';
                }

                if (summary.participants) {
                    summary.participants.textContent = count;
                }

                if (summary.total) {
                    summary.total.textContent = total > 0
                        ? new Intl.NumberFormat('fr-FR').format(total) + ' DT'
                        : 'Gratuit';
                }
            }

            form.addEventListener('change', function (event) {
                if (event.target === eventSelect) {
                    var option = eventSelect.options[eventSelect.selectedIndex];

                    if (option && option.dataset.slug) {
                        window.location.href = '{{ route('registrations.create') }}?event=' + encodeURIComponent(option.dataset.slug);
                    }

                    return;
                }

                update();
            });

            participants.addEventListener('input', update);

            update();
        })();
    </script>
@endpush
