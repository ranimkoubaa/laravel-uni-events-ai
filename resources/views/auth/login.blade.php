@extends('layouts.app')

@section('title', 'Connexion - IIT Events')
@section('body_class', 'auth-body')

@section('content')
    <section class="auth-page">
        <div class="container">
            <div class="auth-card">
                <div class="auth-form">
                    <h1>Connexion</h1>
                    <p class="auth-sub">Entrez votre e-mail et votre mot de passe.</p>

                    <form action="{{ route('login.attempt') }}" method="POST">
                        @csrf

                        <div class="iit-form-group">
                            <label for="email">Adresse e-mail</label>
                            <input type="email" id="email" name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}" placeholder="vous@exemple.tn" required autofocus
                                autocomplete="username">
                            @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>

                        <div class="iit-form-group">
                            <label for="password">Mot de passe</label>
                            <input type="password" id="password" name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Votre mot de passe" required autocomplete="current-password">
                            @error('password')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>

                        <div class="auth-links">
                            <label class="auth-remember" for="remember">
                                <input type="checkbox" id="remember" name="remember" value="1"
                                    {{ old('remember') ? 'checked' : '' }}>
                                Se souvenir de moi
                            </label>

                            <a href="{{ route('admin.login') }}">
                                <i class="fa fa-lock"></i> Espace Admin
                            </a>
                        </div>

                        <button type="submit" class="auth-submit" style="margin-top:18px;">
                            <i class="fa fa-sign-in"></i> Se connecter
                        </button>
                    </form>
                </div>
            </div>

            <p class="auth-note">
                Pas de compte ?
                <a href="{{ route('register') }}">Créer un compte</a>
            </p>
        </div>
    </section>
@endsection
