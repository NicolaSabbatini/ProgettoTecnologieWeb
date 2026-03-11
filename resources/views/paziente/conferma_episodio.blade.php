@extends('layouts.layout')

@section('title', 'Conferma Episodio')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/conferma_episodio.css') }}">
@endpush

@section('content')
    <div class="container-conferma-disturbo">
        <h1>Conferma i dati inseriti:</h1>
        <p><strong>Disturbo:</strong> {{ $episodio->id_disturbo }}</p>
        <p><strong>Data e ora:</strong> {{ $episodio->data_e_ora }}</p>
        <p><strong>Durata:</strong> {{ $episodio->durata }}</p>
        <p><strong>Intensità:</strong> {{ $episodio->intensità }}</p>

        <form method="POST" action="{{ route('episodi.store') }}">
            @csrf
            <div class="button-container">
                <button type="submit">Conferma</button>
                <a href="#" onclick="history.back()">Modifica</a>
            </div>
        </form>
    </div>
@endsection
