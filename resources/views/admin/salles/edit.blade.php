@extends('layouts.admin')

@section('title', 'Modifier '.$salle->nom.' - Administration IIT Events')
@section('page_title', 'Modifier une salle')

@section('content')
    <div class="admin-page-head">
        <h2>{{ $salle->nom }}</h2>
    </div>

    <form action="{{ route('admin.salles.update', $salle) }}" method="POST" class="iit-form">
        @csrf
        @method('PUT')

        @include('admin.salles._form', ['salle' => $salle])

        <div class="admin-form-card d-flex justify-content-end" style="gap:8px;">
            <a href="{{ route('admin.salles.index') }}" class="iit-btn-outline">Annuler</a>
            <button type="submit" class="primary-btn">Enregistrer</button>
        </div>
    </form>
@endsection
