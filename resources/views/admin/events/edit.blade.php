@extends('layouts.admin')

@section('title', 'Modifier '.$event->title.' - Administration IIT Events')
@section('page_title', 'Modifier un événement')

@section('content')
    <div class="admin-page-head">
        <h2>{{ $event->title }}</h2>
    </div>

    <form action="{{ route('admin.events.update', $event) }}" method="POST" enctype="multipart/form-data" class="iit-form">
        @csrf
        @method('PUT')

        @include('admin.events._form', ['event' => $event, 'categories' => $categories, 'speakers' => $speakers])

        <div class="admin-form-card d-flex justify-content-end" style="gap:8px;">
            <a href="{{ route('admin.events.index') }}" class="iit-btn-outline">Annuler</a>
            <button type="submit" class="primary-btn">Enregistrer</button>
        </div>
    </form>
@endsection
