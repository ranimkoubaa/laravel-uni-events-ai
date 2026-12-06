@extends('layouts.app')

@section('title', 'Créer un compte - IIT Events')
@section('body_class', 'auth-body')

@section('content')
    @php
        $selectedRole = old('account_type', 'participant');

        if (! in_array($selectedRole, ['participant', 'organisateur'], true)) {
            $selectedRole = 'participant';
        }

        $selectedEventTypes = (array) old('event_types', []);
    @endphp

    <section class="auth-page">
        <div class="container">
            <div class="auth-card auth-card--wide">
                <div class="auth-visual">
                    @include('layouts.partials.logo', ['variant' => 'white', 'size' => 'md'])

                    <div>
                        <h2 data-role-visual-title>
                            {{ $selectedRole === 'organisateur' ? 'Compte organisateur' : 'Compte participant' }}
                        </h2>
                        <p data-role-visual-text>
                            {{ $selectedRole === 'organisateur'
                                ? 'Présentez vos événements et gérez vos inscriptions.'
                                : 'Inscrivez-vous aux événements de l\'IIT Sfax.' }}
                        </p>

                        <ul>
                            <li><i class="fa fa-check-circle"></i> Inscription gratuite</li>
                            <li><i class="fa fa-check-circle"></i> Badge avec QR code</li>
                            <li><i class="fa fa-check-circle"></i> Certificat de participation</li>
                        </ul>
                    </div>

                    <p class="iit-small" style="position:relative;z-index:1;margin:0;">
                        IIT Events &mdash; Institut International de Technologie de Sfax
                    </p>
                </div>

                <div class="auth-form">
                    <h1>Créer un compte</h1>
                    <p class="auth-sub">Choisissez votre profil, puis remplissez vos informations.</p>

                    <form action="{{ route('register.store') }}" method="POST" id="register-form">
                        @csrf

                        <div class="auth-role-choice" role="radiogroup" aria-label="Type de compte">
                            <label class="auth-role-option {{ $selectedRole === 'participant' ? 'is-active' : '' }}"
                                data-role-option="participant">
                                <input type="radio" name="account_type" value="participant"
                                    {{ $selectedRole === 'participant' ? 'checked' : '' }}>
                                <span class="auth-role-icon"><i class="fa fa-user"></i></span>
                                <span>
                                    <strong>Participant</strong>
                                    <small>Je souhaite m'inscrire aux événements.</small>
                                </span>
                            </label>

                            <label class="auth-role-option {{ $selectedRole === 'organisateur' ? 'is-active' : '' }}"
                                data-role-option="organisateur">
                                <input type="radio" name="account_type" value="organisateur"
                                    {{ $selectedRole === 'organisateur' ? 'checked' : '' }}>
                                <span class="auth-role-icon"><i class="fa fa-briefcase"></i></span>
                                <span>
                                    <strong>Organisateur</strong>
                                    <small>Je souhaite organiser mes propres événements.</small>
                                </span>
                            </label>
                        </div>

                        @error('account_type')
                            <span class="invalid-feedback d-block" style="margin-bottom:14px;">{{ $message }}</span>
                        @enderror

                        <div class="row">
                            <div class="col-md-6">
                                <div class="iit-form-group">
                                    <label for="prenom">Prénom</label>
                                    <input type="text" id="prenom" name="prenom"
                                        class="form-control @error('prenom') is-invalid @enderror"
                                        value="{{ old('prenom') }}" placeholder="Votre prénom" required>
                                    @error('prenom')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="iit-form-group">
                                    <label for="name">Nom</label>
                                    <input type="text" id="name" name="name"
                                        class="form-control @error('name') is-invalid @enderror"
                                        value="{{ old('name') }}" placeholder="Votre nom" required>
                                    @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>

                        <div class="iit-form-group">
                            <label for="email">Adresse e-mail</label>
                            <input type="email" id="email" name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}" placeholder="vous@exemple.tn" required
                                autocomplete="username">
                            @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="iit-form-group">
                                    <label for="password">Mot de passe</label>
                                    <input type="password" id="password" name="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        placeholder="8 caractères minimum" required autocomplete="new-password">
                                    @error('password')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="iit-form-group">
                                    <label for="password_confirmation">Confirmation du mot de passe</label>
                                    <input type="password" id="password_confirmation" name="password_confirmation"
                                        class="form-control @error('password_confirmation') is-invalid @enderror"
                                        placeholder="Retapez le mot de passe" required autocomplete="new-password">
                                    @error('password_confirmation')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>

                        <div class="auth-extra-fields" data-organizer-fields{{ $selectedRole !== 'organisateur' ? ' hidden' : '' }}>
                            <div class="auth-extra-title">
                                <i class="fa fa-briefcase"></i>
                                Informations Organisateur
                            </div>

                            <div class="auth-pending-note">
                                <i class="fa fa-info-circle"></i>
                                <span>
                                    Votre compte Organisateur sera activé après validation de votre demande par
                                    l'administrateur. En attendant, vous conservez un compte Participant.
                                </span>
                            </div>

                            <div class="iit-form-group">
                                <label for="telephone">Numéro de téléphone</label>
                                <input type="text" id="telephone" name="telephone"
                                    class="form-control @error('telephone') is-invalid @enderror"
                                    value="{{ old('telephone') }}" placeholder="+216 00 000 000"
                                    data-organizer-required autocomplete="tel">
                                @error('telephone')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>

                            <div class="iit-form-group">
                                <label for="department">Département / Spécialité</label>
                                <input type="text" id="department" name="department"
                                    class="form-control @error('department') is-invalid @enderror"
                                    value="{{ old('department') }}"
                                    placeholder="Ex. Génie informatique, Marketing, etc."
                                    data-organizer-required>
                                @error('department')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>

                            <div class="iit-form-group">
                                <label for="motivation">Motif de la demande pour devenir Organisateur</label>
                                <textarea id="motivation" name="motivation" rows="4"
                                    class="form-control @error('motivation') is-invalid @enderror"
                                    placeholder="Présentez votre projet d'organisation d'événements..."
                                    data-organizer-required>{{ old('motivation') }}</textarea>
                                @error('motivation')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>

                            <div class="iit-form-group">
                                <label>Types d'événements souhaités</label>

                                <div class="auth-event-types @error('event_types') is-invalid @enderror">
                                    @foreach (\App\Models\OrganizerRequest::EVENT_TYPES as $value => $label)
                                        <label class="auth-event-type">
                                            <input type="checkbox" name="event_types[]" value="{{ $value }}"
                                                {{ in_array($value, $selectedEventTypes, true) ? 'checked' : '' }}>
                                            <span>{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>

                                <div class="iit-small iit-muted" style="margin-top:6px;">
                                    Sélectionnez au moins un type d'événement.
                                </div>
                                @error('event_types')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                @error('event_types.*')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>
                        </div>

                        <button type="submit" class="auth-submit" style="margin-top:8px;" data-auth-submit>
                            <i class="fa {{ $selectedRole === 'organisateur' ? 'fa-paper-plane' : 'fa-user-plus' }}"
                                data-submit-icon></i>
                            <span data-submit-label>
                                {{ $selectedRole === 'organisateur' ? 'Envoyer ma demande' : 'Créer mon compte' }}
                            </span>
                        </button>
                    </form>

                    <div class="auth-links" style="justify-content:center;">
                        <span>Déjà inscrit ? <a href="{{ route('login') }}">Se connecter</a></span>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        (function () {
            const form = document.getElementById('register-form');

            if (!form) {
                return;
            }

            const roleInputs = form.querySelectorAll('input[name="account_type"]');
            const organizerFields = form.querySelector('[data-organizer-fields]');
            const requiredFields = form.querySelectorAll('[data-organizer-required]');
            const submitLabel = form.querySelector('[data-submit-label]');
            const submitIcon = form.querySelector('[data-submit-icon]');
            const visualTitle = document.querySelector('[data-role-visual-title]');
            const visualText = document.querySelector('[data-role-visual-text]');

            function selectedRole() {
                const checked = form.querySelector('input[name="account_type"]:checked');

                return checked ? checked.value : 'participant';
            }

            function updateForm() {
                const role = selectedRole();
                const isOrganizer = role === 'organisateur';

                form.classList.toggle('is-organizer', isOrganizer);
                organizerFields.hidden = !isOrganizer;

                requiredFields.forEach(function (field) {
                    field.required = isOrganizer;
                });

                form.querySelectorAll('[data-role-option]').forEach(function (option) {
                    option.classList.toggle('is-active', option.dataset.roleOption === role);
                });

                if (submitLabel) {
                    submitLabel.textContent = isOrganizer ? 'Envoyer ma demande' : 'Créer mon compte';
                }

                if (submitIcon) {
                    submitIcon.className = 'fa ' + (isOrganizer ? 'fa-paper-plane' : 'fa-user-plus');
                }

                if (visualTitle) {
                    visualTitle.textContent = isOrganizer ? 'Compte organisateur' : 'Compte participant';
                }

                if (visualText) {
                    visualText.textContent = isOrganizer
                        ? 'Présentez vos événements et gérez vos inscriptions.'
                        : 'Inscrivez-vous aux événements de l\'IIT Sfax.';
                }
            }

            roleInputs.forEach(function (input) {
                input.addEventListener('change', updateForm);
            });

            updateForm();
        })();
    </script>
@endpush
