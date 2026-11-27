@extends('layouts.admin')

@section('title', 'Scanner un badge - Administration IIT Events')
@section('page_title', 'Scanner un badge')

@section('content')
    <div class="admin-page-head">
        <div>
            <h2>Contrôle d'accès</h2>
            <p>Saisissez le code QR du badge.</p>
        </div>
        <a href="{{ route('admin.badges.index') }}" class="iit-btn-outline">
            <i class="fa fa-arrow-left"></i> Retour aux badges
        </a>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="admin-card">
                <div class="admin-card-title">Valider une entrée</div>

                <form action="{{ route('admin.badges.scan.check') }}" method="POST" class="iit-form">
                    @csrf

                    <div class="iit-form-group">
                        <label for="code">Code QR du badge <span style="color:#b3261e;">*</span></label>
                        <input type="text" id="code" name="code"
                            class="form-control @error('code') is-invalid @enderror"
                            value="{{ old('code') }}" placeholder="BADGE-XXXXXXXXXXXX"
                            required autofocus autocomplete="off" style="font-family:monospace;">
                        @error('code')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        <span class="iit-help">
                            Le code figure sous le QR du badge.
                        </span>
                    </div>

                    <button type="submit" class="primary-btn">
                        <i class="fa fa-check-circle"></i> Valider l'entrée
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="admin-card">
                <div class="admin-card-title">Comment ça marche ?</div>

                <ul class="iit-info-list">
                    <li>
                        <i class="fa fa-1"></i>
                        <div><strong>1. Créer le badge</strong>Depuis l'inscription confirmée.</div>
                    </li>
                    <li>
                        <i class="fa fa-2"></i>
                        <div><strong>2. Imprimer le badge</strong>Le QR et le code y figurent.</div>
                    </li>
                    <li>
                        <i class="fa fa-3"></i>
                        <div><strong>3. Contrôler l'entrée</strong>Saisir le code du badge.</div>
                    </li>
                </ul>

                <div class="iit-divider"></div>

                <p class="iit-small iit-muted mb-0">
                    Badge déjà scanné : l'heure du premier passage est gardée.
                    Les inscriptions annulées sont refusées.
                </p>
            </div>
        </div>
    </div>
@endsection
