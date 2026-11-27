@extends('layouts.admin')

@section('title', 'Modifier '.$ticket->name.' - Administration IIT Events')
@section('page_title', 'Modifier une formule')

@section('content')
    <div class="admin-page-head">
        <h2>{{ $ticket->name }}</h2>
    </div>

    <form action="{{ route('admin.tickets.update', $ticket) }}" method="POST" class="iit-form">
        @csrf
        @method('PUT')

        @include('admin.tickets._form', ['ticket' => $ticket])

        <div class="admin-form-card d-flex justify-content-end" style="gap:8px;">
            <a href="{{ route('admin.tickets.index') }}" class="iit-btn-outline">Annuler</a>
            <button type="submit" class="primary-btn">Enregistrer</button>
        </div>
    </form>
@endsection
