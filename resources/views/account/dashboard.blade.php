@extends('layouts.app')

@section('title', 'Mon espace - IIT Events')
@section('body_class', 'account-body')

@section('content')
    <section class="iit-section-sm">
        <div class="container">

            <div class="account-hero">
                <div>
                    <h2>Bonjour {{ $user->prenom ?: $user->name }} 👋</h2>
                    <p>Vos inscriptions, badges et certificats sont ici.</p>
                </div>

                <div class="account-hero-actions">
                    <a href="{{ route('events.index') }}" class="iit-btn-white">
                        <i class="fa fa-calendar"></i> Voir les événements
                    </a>
                    <a href="{{ route('participant.profile') }}" class="iit-btn-ghost">
                        <i class="fa fa-user"></i> Mon profil
                    </a>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="account-section-title">
                        <h3>Mes inscriptions</h3>
                        <a href="{{ route('registrations.create') }}" class="iit-btn-outline">
                            <i class="fa fa-plus"></i> Nouvelle inscription
                        </a>
                    </div>

                    @forelse ($registrations as $registration)
                        <div class="account-registration">
                            <div>
                                <h4>
                                    <a href="{{ $registration->event ? route('events.show', $registration->event) : '#' }}">
                                        {{ $registration->event?->title ?? 'Événement supprimé' }}
                                    </a>
                                </h4>

                                <div class="reg-meta">
                                    <span><i class="fa fa-calendar"></i>{{ $registration->event?->date_label ?? '—' }}</span>
                                    <span><i class="fa fa-map-marker"></i>{{ $registration->event?->location ?? 'IIT Sfax' }}</span>
                                    <span><i class="fa fa-hashtag"></i>{{ $registration->reference }}</span>
                                    <span>
                                        <span class="iit-badge" style="background: {{ $registration->status_color }};">
                                            {{ $registration->status_label }}
                                        </span>
                                    </span>
                                </div>
                            </div>

                            <div class="reg-actions">
                                <a href="{{ route('registrations.show', $registration) }}">
                                    <i class="fa fa-eye"></i> Détail
                                </a>

                                @if ($registration->status === 'confirmed')
                                    <a href="{{ route('registrations.badge', $registration) }}" class="is-primary">
                                        <i class="fa fa-qrcode"></i> Badge
                                    </a>
                                    <a href="{{ route('registrations.certificat', $registration) }}">
                                        <i class="fa fa-certificate"></i> Certificat
                                    </a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="iit-empty">
                            <i class="fa fa-ticket"></i>
                            <h4>Aucune inscription pour le moment</h4>
                            <p>Choisissez un événement pour vous inscrire.</p>
                            <a href="{{ route('events.index') }}" class="primary-btn" style="margin-top:14px;">
                                Voir les événements
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
@endsection
