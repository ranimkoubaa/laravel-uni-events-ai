@extends('layouts.admin')

@section('title', 'Nouvelle salle - Administration IIT Events')
@section('page_title', 'Nouvelle salle')

@section('content')
    <div class="admin-page-head">
        <div>
            <h2>Créer une salle</h2>
            <p>Associez-la aux événements.</p>
        </div>
        <a href="{{ route('admin.salles.index') }}" class="iit-btn-outline">
            <i class="fa fa-arrow-left"></i> Retour
        </a>
    </div>

    <form action="{{ route('admin.salles.store') }}" method="POST" class="iit-form">
        @csrf

        @include('admin.salles._form', ['salle' => $salle])

        <div class="admin-form-card d-flex justify-content-between align-items-center flex-wrap" style="gap:10px;">
            <span class="iit-small iit-muted">Champs obligatoires : <span style="color:#b3261e;">*</span></span>
            <div class="d-flex" style="gap:8px;">
                <a href="{{ route('admin.salles.index') }}" class="iit-btn-outline">Annuler</a>
                <button type="submit" class="primary-btn"><i class="fa fa-check"></i> Créer</button>
            </div>
        </div>
    </form>
@endsection
