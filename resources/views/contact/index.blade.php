@extends('layouts.app')

@section('title', 'Contact - IIT Events')
@section('meta_description', 'Contact IIT Events : événements, inscriptions, partenariats.')

@section('content')
    @include('layouts.partials.breadcrumb', ['title' => 'Contact', 'current' => 'Nous contacter'])

    <section class="iit-section">
        <div class="container">
            <div class="row">

                <div class="col-lg-5">
                    <div class="iit-section-title">
                        <h2>Contactez-nous</h2>
                        <p>
                            Une question ? Écrivez-nous.
                        </p>
                    </div>

                    <div class="iit-contact-info">
                        <ul>
                            <li>
                                <i class="fa fa-map-marker"></i>
                                <div>
                                    <strong>{{ config('iit.institute') }}</strong><br>
                                    {{ config('iit.address') }}
                                </div>
                            </li>
                            <li>
                                <i class="fa fa-phone"></i>
                                <div>
                                    <a href="tel:{{ str_replace(' ', '', config('iit.phone')) }}">
                                        {{ config('iit.phone') }}
                                    </a>
                                </div>
                            </li>
                            <li>
                                <i class="fa fa-envelope"></i>
                                <div>
                                    <a href="mailto:{{ config('iit.email') }}">{{ config('iit.email') }}</a>
                                </div>
                            </li>
                            <li>
                                <i class="fa fa-globe"></i>
                                <div>
                                    <a href="{{ config('iit.website') }}" target="_blank" rel="noopener">
                                        {{ config('iit.website') }}
                                    </a>
                                </div>
                            </li>
                        </ul>

                        <p class="iit-small iit-muted">Nos réseaux sociaux</p>
                        <div class="iit-social-lg">
                            <a href="{{ config('iit.social.facebook') }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa fa-facebook"></i></a>
                            <a href="{{ config('iit.social.instagram') }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="fa fa-instagram"></i></a>
                            <a href="{{ config('iit.social.linkedin') }}" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fa fa-linkedin"></i></a>
                            <a href="{{ config('iit.social.youtube') }}" target="_blank" rel="noopener" aria-label="YouTube"><i class="fa fa-youtube-play"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="iit-content-card">
                        <h3>Envoyer un message</h3>

                        <form action="{{ route('contact.store') }}" method="POST" class="iit-form">
                            @csrf

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="iit-form-group">
                                        <label for="name">Nom complet <span style="color:#b3261e;">*</span></label>
                                        <input type="text" id="name" name="name"
                                            class="form-control @error('name') is-invalid @enderror"
                                            value="{{ old('name') }}" required>
                                        @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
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
                                        <label for="phone">Téléphone</label>
                                        <input type="text" id="phone" name="phone"
                                            class="form-control @error('phone') is-invalid @enderror"
                                            value="{{ old('phone') }}" placeholder="+216 ...">
                                        @error('phone')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="iit-form-group">
                                        <label for="subject">Sujet <span style="color:#b3261e;">*</span></label>
                                        <input type="text" id="subject" name="subject"
                                            class="form-control @error('subject') is-invalid @enderror"
                                            value="{{ old('subject') }}" required>
                                        @error('subject')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="iit-form-group">
                                        <label for="message">Message <span style="color:#b3261e;">*</span></label>
                                        <textarea id="message" name="message" rows="6"
                                            class="form-control @error('message') is-invalid @enderror"
                                            required>{{ old('message') }}</textarea>
                                        @error('message')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="primary-btn">
                                <i class="fa fa-paper-plane"></i> Envoyer le message
                            </button>
                        </form>
                    </div>
                </div>

            </div>

            <div class="iit-map" style="margin-top:30px;">
                <iframe
                    src="https://www.google.com/maps?q=Institut%20International%20de%20Technologie%20Sfax%20Tunisia&output=embed"
                    allowfullscreen=""
                    loading="lazy"
                    title="Localisation de l'IIT Sfax">
                </iframe>
            </div>
        </div>
    </section>
@endsection
