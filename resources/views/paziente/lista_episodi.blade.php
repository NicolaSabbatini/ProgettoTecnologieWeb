@extends('layouts.layout')

@section('title', 'Lista episodi')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/gestisci_disturbi.css') }}">
@endpush

@section('content')
<div class="container-disturbi">
    <div class="container-lista">


        <div class="titolo"><h1>I Tuoi Episodi</h1></div>
        <div class="aggiungi"><a href="{{route('aggiungi_episodio')}}"><button class="">Aggiungi un episodio</button></a></div>
        <br>    
        
        <table class="disturbi-table">
            <thead>
                <tr>
                    <th>Tipo Disturbo</th>
                    <th>Data e Orario</th>
                    <th>Durata Episodio</th>
                    <th>Intensità</th>
                    <th>Elimina</th>
                </tr>
            </thead>
            <tbody>
                @isset($episodi)
                @foreach ($episodi as $episodio)
                <tr class="elemento">
                    <td>{{ $episodio->nome }}</td>
                    <td>{{ $episodio->data_e_ora }}</td>
                    <td>{{ $episodio->durata }}</td>
                    <td>{{ $episodio->intensità }}</td>
                    <td><form onsubmit = "confermaEliminazioneEpisodio(event,'{{ $episodio->nome }}')" action="{{ route('elimina_episodio', ['id' => $episodio->id]) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="elimina-btn">Elimina </button>
                </form></td>
                </tr>
                @endforeach
                @endisset
            </tbody>
        </table>       
    </div>
</div>
@endsection
