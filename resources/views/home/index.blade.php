@extends('layouts.app')

@section('content')
    @include('home.sections.hero')
    @include('home.sections.counter')
    @include('home.sections.about')
    @include('home.sections.intervenants')
    @include('home.sections.schedule')
    @include('home.sections.pricing')
    @include('home.sections.actualites')
    @include('home.sections.newsletter')
    @include('home.sections.contact')
@endsection
