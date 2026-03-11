@extends('layouts.layout')

@section('title', 'Registra episodio')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/aggiungi_episodio.css') }}">
@endpush

@section('content')
    <div class="container-registra-disturbo">
        <form onsubmit="successoAggiuntaEpisodio(event)" method="POST" action="{{ route('aggiungi_episodio.store') }}">
            @csrf
            <h1>Registrazione episodio di disturbo</h1>
            
            <label for="disturbo">Disturbo:</label>
            <select id="disturbo" name="disturbo">
            @foreach($disturbi as $disturbo)
                <option value="{{ $disturbo }}">{{ $disturbo }}</option>
            @endforeach
            </select>
            @if ($errors->first('disturbo'))
                <ul class="errors">
                    @foreach ($errors->get('disturbo') as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif

            <label for="data_e_ora">Data e ora:</label>
            <input type="datetime-local" id="data_e_ora" name="data_e_ora">
            @if ($errors->first('data_e_ora'))
                <ul class="errors">
                    @foreach ($errors->get('data_e_ora') as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif

            <label for="durata">Durata (secondi):</label>
            <input type="number" id="durata" name="durata">
            @if ($errors->first('durata'))
                <ul class="errors">
                    @foreach ($errors->get('durata') as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif
            
            <label for="intensità">Intensità:</label>
            <select id="intensità" name="intensità">
                <option value="1"> 1 </option>
                <option value="2"> 2 </option>
                <option value="3"> 3 </option>
                <option value="4"> 4 </option>
                <option value="5"> 5 </option>
                <option value="6"> 6 </option>
                <option value="7"> 7 </option>
                <option value="8"> 8 </option>
                <option value="9"> 9 </option>
                <option value="10"> 10 </option>
            </select>
            @if ($errors->first('intensità'))
                <ul class="errors">
                    @foreach ($errors->get('intensità') as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif
            
            <div class="button-container">
                <button type="submit">Registra Disturbo</button>
            </div>
        </form>
    </div>
@endsection
