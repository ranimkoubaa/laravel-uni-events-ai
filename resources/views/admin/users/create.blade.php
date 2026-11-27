@extends('layouts.admin')

@section('title', 'Nouvel utilisateur - Administration IIT Events')
@section('page_title', 'Nouvel utilisateur')

@section('content')
    <div class="admin-page-head">
        <div>
            <h2>Créer un utilisateur</h2>
            <p>Le compte est créé automatiquement.</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="iit-btn-outline">
            <i class="fa fa-arrow-left"></i> Retour
        </a>
    </div>

    <form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data" class="iit-form">
        @csrf

        @include('admin.users._form', ['user' => $user])

        <div class="admin-form-card d-flex justify-content-between align-items-center flex-wrap" style="gap:10px;">
            <span class="iit-small iit-muted">Champs obligatoires : <span style="color:#b3261e;">*</span></span>
            <div class="d-flex" style="gap:8px;">
                <a href="{{ route('admin.users.index') }}" class="iit-btn-outline">Annuler</a>
                <button type="submit" class="primary-btn"><i class="fa fa-check"></i> Créer le compte</button>
            </div>
        </div>
    </form>
@endsection
