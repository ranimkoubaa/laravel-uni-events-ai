@extends('layouts.admin')

@section('title', 'Nouvel événement - Administration IIT Events')
@section('page_title', 'Nouvel événement')

@section('content')
    <div class="admin-page-head">
        <div>
            <h2>Créer un événement</h2>
            <p>Ces informations apparaissent sur le site.</p>
        </div>
        <a href="{{ route('admin.events.index') }}" class="iit-btn-outline">
            <i class="fa fa-arrow-left"></i> Retour
        </a>
    </div>

    <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data" class="iit-form">
        @csrf

        @include('admin.events._form', ['event' => $event, 'categories' => $categories, 'speakers' => $speakers])

        <div class="admin-form-card d-flex justify-content-between align-items-center flex-wrap" style="gap:10px;">
            <span class="iit-small iit-muted">
                Champs obligatoires : <span style="color:#b3261e;">*</span>
            </span>
            <div class="d-flex" style="gap:8px;">
                <a href="{{ route('admin.events.index') }}" class="iit-btn-outline">Annuler</a>
                <button type="submit" class="primary-btn">
                    <i class="fa fa-check"></i> Créer l'événement
                </button>
            </div>
        </div>
    </form>
@endsection
