@extends('layouts.layout')

@section('title', 'Home Page')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endpush

@section('content')
<div class="panoramica">
    <div class="prima-parte">
        <div class="primo-testo">
            <h1>Consulenze con Esperti di Neurologia e Fisioterapia</h1>
            <p>I nostri specialisti sono a tua disposizione per consulenze online, rispondendo alle tue domande e preoccupazioni</p>
        </div>
        <div class="immagine1">
            <img src="{{ asset('img/immagine1.png') }}" alt="Immagine1">
        </div>
    </div>
    <br>
    <div class="seconda-parte">
        <div class="secondo-testo">
            <h1>Monitoraggio Continuo della Tua Salute</h1>
            <p>Utilizziamo tecnologie avanzate per monitorare i tuoi progressi e adattare i trattamenti in tempo reale</p>
        </div>
        <div class="immagine2">
            <img src="{{ asset('img/immagine3.jpg') }}" alt="Immagine2">
        </div>
    </div>
</div>
@endsection