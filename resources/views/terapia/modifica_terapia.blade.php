@extends('layouts.layout')

@section('title', 'Modifica Terapia')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/insert_nuova_faq.css') }}">
@endpush

@section('content')
    <div class="container-nuova-faq">
        <form onsubmit="confermaModificaTerapia(event)"class="contact-form" id="modifica_terapia" name="modifica_terapia" enctype="multipart/form-data" method="post" action="{{ route('update_terapia', ['idT' => $terapia->id, 'idP' => $paziente->id]) }}">
            @csrf
            <h1>Modifica terapia per {{ $paziente->nome }} {{ $paziente->cognome }} </h1>

            <div class="primo-campo">
                <label for="nome">nome:</label>
                <input type="text" id="nome" name="nome" value="{{$terapia->nome}}" required>
            </div>
            <br>
            <div class="secondo-campo">
                <label for="descrizione">descrizione:</label>
                <textarea name="descrizione" id="descrizione" required>{{$terapia->descrizione}}</textarea>
            </div>
            
            
            <div class="button-container">
                <button type="submit">Conferma</button>
            </div>
        </form>
    </div>
@endsection