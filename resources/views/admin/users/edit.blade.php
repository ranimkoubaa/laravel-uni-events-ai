@extends('layouts.admin')

@section('title', 'Modifier '.$user->nom_complet.' - Administration IIT Events')
@section('page_title', 'Modifier un utilisateur')

@section('content')
    <div class="admin-page-head">
        <h2>{{ $user->nom_complet }}</h2>
    </div>

    <form action="{{ route('admin.users.update', $user) }}" method="POST" enctype="multipart/form-data" class="iit-form">
        @csrf
        @method('PUT')

        @include('admin.users._form', ['user' => $user])

        <div class="admin-form-card d-flex justify-content-end" style="gap:8px;">
            <a href="{{ route('admin.users.index') }}" class="iit-btn-outline">Annuler</a>
            <button type="submit" class="primary-btn">Enregistrer</button>
        </div>
    </form>
@endsection
