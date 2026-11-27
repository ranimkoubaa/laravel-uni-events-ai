@extends('layouts.app')

@section('title', 'Créer un compte - IIT Events')
@section('body_class', 'auth-body')

@section('content')
    <section class="auth-page">
        <div class="container">
            <div class="auth-card">
                <div class="auth-visual">
                    @include('layouts.partials.logo', ['variant' => 'white', 'size' => 'md'])

                    <div>
                        <h2>Compte participant</h2>
                        <p>
                            Inscrivez-vous aux événements de l'IIT Sfax.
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
                    <p class="auth-sub">Remplissez vos informations.</p>

                    <form action="{{ route('register.store') }}" method="POST">
                        @csrf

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
                                    <label for="telephone">Téléphone</label>
                                    <input type="text" id="telephone" name="telephone"
                                        class="form-control @error('telephone') is-invalid @enderror"
                                        value="{{ old('telephone') }}" placeholder="+216 00 000 000" required>
                                    @error('telephone')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="iit-form-group">
                                    <label for="date_naissance">Date de naissance</label>
                                    <input type="date" id="date_naissance" name="date_naissance"
                                        class="form-control @error('date_naissance') is-invalid @enderror"
                                        value="{{ old('date_naissance') }}">
                                    @error('date_naissance')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>

                        <div class="iit-form-group">
                            <label for="adresse">Adresse</label>
                            <input type="text" id="adresse" name="adresse"
                                class="form-control @error('adresse') is-invalid @enderror"
                                value="{{ old('adresse') }}" placeholder="Adresse (facultatif)">
                            @error('adresse')<span class="invalid-feedback">{{ $message }}</span>@enderror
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
                                    <label for="password_confirmation">Confirmation</label>
                                    <input type="password" id="password_confirmation" name="password_confirmation"
                                        class="form-control" placeholder="Retapez le mot de passe" required
                                        autocomplete="new-password">
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="auth-submit" style="margin-top:8px;">
                            <i class="fa fa-user-plus"></i> Créer mon compte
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
