@extends('layouts.app')

@section('title', 'Page introuvable - IIT Events')

@section('content')
    @include('layouts.partials.breadcrumb', ['title' => 'Erreur 404', 'current' => 'Page introuvable'])

    <section class="iit-section">
        <div class="container">
            <div class="iit-empty">
                <i class="fa fa-compass"></i>
                <h4>Cette page n'existe pas</h4>
                <p>Le lien est peut-être incorrect ou la page a été déplacée.</p>
                <a href="{{ route('home') }}" class="primary-btn" style="margin-top:15px;">
                    <i class="fa fa-home"></i> Retour à l'accueil
                </a>
            </div>
        </div>
    </section>
@endsection
