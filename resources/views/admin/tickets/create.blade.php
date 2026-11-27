@extends('layouts.admin')

@section('title', 'Nouvelle formule - Administration IIT Events')
@section('page_title', 'Nouvelle formule')

@section('content')
    <div class="admin-page-head">
        <div>
            <h2>Créer une formule d'inscription</h2>
            <p>Elles apparaissent à l'inscription.</p>
        </div>
        <a href="{{ route('admin.tickets.index') }}" class="iit-btn-outline">
            <i class="fa fa-arrow-left"></i> Retour
        </a>
    </div>

    <form action="{{ route('admin.tickets.store') }}" method="POST" class="iit-form">
        @csrf

        @include('admin.tickets._form', ['ticket' => $ticket])

        <div class="admin-form-card d-flex justify-content-between align-items-center flex-wrap" style="gap:10px;">
            <span class="iit-small iit-muted">Champs obligatoires : <span style="color:#b3261e;">*</span></span>
            <div class="d-flex" style="gap:8px;">
                <a href="{{ route('admin.tickets.index') }}" class="iit-btn-outline">Annuler</a>
                <button type="submit" class="primary-btn"><i class="fa fa-check"></i> Créer</button>
            </div>
        </div>
    </form>
@endsection
