<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Connexion administration - IIT Events</title>

    <link rel="icon" href="{{ asset('assets/img/favicon-iit.png') }}" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Work+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/rocker/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/rocker/css/icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/font-awesome.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/iit.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/admin.css') }}" rel="stylesheet">
</head>

<body class="admin-login-body">

    <div class="admin-login-card">
        <div class="admin-login-brand">
            @include('layouts.partials.logo', ['size' => 'md'])
            <span class="iit-badge-role">Espace administration</span>
        </div>

        <h1>Connexion</h1>
        <p class="admin-login-sub">Accès aux administrateurs et organisateurs.</p>

        @include('layouts.partials.flash')

        @if ($errors->any())
            <div class="iit-alert iit-alert-danger">
                <i class="fa fa-exclamation-circle"></i> {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.attempt') }}" method="POST" class="iit-form">
            @csrf

            <div class="iit-form-group">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email"
                    class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}"
                    placeholder="admin@iit.tn" required autofocus autocomplete="username">
                @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="iit-form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    placeholder="Votre mot de passe" required autocomplete="current-password">
                @error('password')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="admin-login-row">
                <label for="remember">
                    <input type="checkbox" id="remember" name="remember" value="1"
                        {{ old('remember') ? 'checked' : '' }}>
                    Se souvenir de moi
                </label>
            </div>

            <button type="submit" class="admin-login-submit">
                <i class="fa fa-lock"></i> Se connecter
            </button>
        </form>

        <p class="admin-login-back">
            <a href="{{ route('home') }}"><i class="fa fa-arrow-left"></i> Retour au site public</a>
        </p>
    </div>

</body>

</html>
