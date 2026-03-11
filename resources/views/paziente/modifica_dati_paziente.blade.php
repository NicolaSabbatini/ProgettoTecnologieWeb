@extends('layouts.layout')

@section('title', 'Modifica dati anagrafici')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/registra_paziente.css') }}">
@endpush

@section('content')
    <div class="register-patient-container">                                   <!--TRADURRE IN SPATIE HTML (NON OBBLIGATORIO)-->
        <form onsubmit = "confermaModificaDati(event)" method="POST" action="{{route('modifica_dati_paziente')}}">
            @csrf
            <h1>Aggiorna dati anagrafici</h1>

            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome" value="{{Auth::user()->nome}}">
            @if ($errors->first('nome'))
                <ul class="errors">
                    @foreach ($errors->get('nome') as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif
            
            <label for="cognome">Cognome:</label>
            <input type="text" id="cognome" name="cognome" value="{{Auth::user()->cognome}}">
            @if ($errors->first('cognome'))
                <ul class="errors">
                    @foreach ($errors->get('cognome') as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif
            
            <label for="data_di_nascita">Data di Nascita:</label>
            <input type="date" id="data_di_nascita" name="data_di_nascita" value="{{Auth::user()->data_di_nascita}}">
            @if ($errors->first('data_di_nascita'))
                <ul class="errors">
                    @foreach ($errors->get('data_di_nascita') as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif
            
            <label for="genere">Genere:</label>
            <select id="genere" name="genere" value="{{Auth::user()->genere}}" required>
                <option value="maschio">Maschio</option>
                <option value="femmina">Femmina</option>
                <option value="altro">Altro</option>
            </select>
            
            <label for="indirizzo">Indirizzo:</label>
            <input type="text" id="indirizzo" name="indirizzo" value="{{Auth::user()->indirizzo}}">
            @if ($errors->first('indirizzo'))
                <ul class="errors">
                    @foreach ($errors->get('indirizzo') as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif
            
            <label for="telefono">Telefono:</label>
            <input type="tel" id="telefono" name="telefono" value="{{Auth::user()->telefono}}">
            @if ($errors->first('telefono'))
                <ul class="errors">
                    @foreach ($errors->get('telefono') as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif
            
            <label for="email">E-mail:</label>
            <input type="email" id="email" name="email" value="{{Auth::user()->email}}">
            @if ($errors->first('email'))
                <ul class="errors">
                    @foreach ($errors->get('email') as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif
            
            <div class="button-container">
                <button type="submit">Aggiorna dati</button>
            </div>
        </form>
    </div>
@endsection
