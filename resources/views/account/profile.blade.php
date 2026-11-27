@extends('layouts.app')

@section('title', 'Mon profil - IIT Events')
@section('body_class', 'account-body')

@section('content')
    <section class="iit-section-sm">
        <div class="container">
            <div class="account-hero">
                <div>
                    <h2>Mon profil</h2>
                </div>

                <div class="account-hero-actions">
                    <a href="{{ route('participant.dashboard') }}" class="iit-btn-white">
                        <i class="fa fa-arrow-left"></i> Mon espace
                    </a>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="account-panel">
                        <h3>Informations personnelles</h3>

                        <form action="{{ route('participant.profile.update') }}" method="POST" class="iit-form">
                            @csrf
                            @method('PATCH')

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="iit-form-group">
                                        <label for="prenom">Prénom</label>
                                        <input type="text" id="prenom" name="prenom"
                                            class="form-control @error('prenom') is-invalid @enderror"
                                            value="{{ old('prenom', $user->prenom) }}">
                                        @error('prenom')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="iit-form-group">
                                        <label for="name">Nom</label>
                                        <input type="text" id="name" name="name"
                                            class="form-control @error('name') is-invalid @enderror"
                                            value="{{ old('name', $user->name) }}" required>
                                        @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                            </div>

                            <div class="iit-form-group">
                                <label for="email">Adresse e-mail</label>
                                <input type="email" id="email" name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email', $user->email) }}" required>
                                @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="iit-form-group">
                                        <label for="telephone">Téléphone</label>
                                        <input type="text" id="telephone" name="telephone"
                                            class="form-control @error('telephone') is-invalid @enderror"
                                            value="{{ old('telephone', $user->telephone) }}" required>
                                        @error('telephone')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="iit-form-group">
                                        <label for="date_naissance">Date de naissance</label>
                                        <input type="date" id="date_naissance" name="date_naissance"
                                            class="form-control @error('date_naissance') is-invalid @enderror"
                                            value="{{ old('date_naissance', $user->date_naissance) }}">
                                        @error('date_naissance')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                    </div>
                                </div>
                            </div>

                            <div class="iit-form-group">
                                <label for="adresse">Adresse</label>
                                <input type="text" id="adresse" name="adresse"
                                    class="form-control @error('adresse') is-invalid @enderror"
                                    value="{{ old('adresse', $user->adresse) }}" placeholder="Adresse (facultatif)">
                                @error('adresse')<span class="invalid-feedback">{{ $message }}</span>@enderror
                            </div>

                            <div class="d-flex justify-content-end" style="gap:8px;">
                                <a href="{{ route('participant.dashboard') }}" class="iit-btn-outline">Annuler</a>
                                <button type="submit" class="primary-btn">Enregistrer</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
