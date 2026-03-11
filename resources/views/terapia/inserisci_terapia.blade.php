@extends('layouts.layout')

@section('title', 'Inserisci Terapia')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/insert_nuova_faq.css') }}">
@endpush

@section('content')
    <div class="container-nuova-faq">
        <form class="contact-form" id="inserisci_terapia" name="inserisci_terapia" enctype="multipart/form-data" method="post" action="{{ route('aggiungi_terapia.store', ['id' => $paziente])}}">
            @csrf
            <h1>Inserisci terapia per {{ $paziente->nome }} {{ $paziente->cognome }} </h1>

            
           
            <div class="secondo-campo">
                <label for="nome">nome terapia:</label>
                <input type="text" name="nome" id="nome"></textarea>
                @if ($errors->first('nome'))
                <ul class="errors">
                    @foreach ($errors->get('nome') as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif
            </div>
            <br>
            <div class="secondo-campo">
                <label for="descrizione">descrizione terapia:</label>
                <textarea name="descrizione" id="descrizione"></textarea>
                @if ($errors->first('descrizione'))
                <ul class="errors">
                    @foreach ($errors->get('descrizione') as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif
            </div>
            <div class="button-container">
                <button type="submit">Inserisci Terapia</button>
            </div>
        </form>
    </div>
@endsection