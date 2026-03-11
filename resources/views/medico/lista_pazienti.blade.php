@extends('layouts.layout')

@section('title', 'Lista pazienti')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/gestisci_disturbi.css') }}">
@endpush

@section('content')
<div class="container-disturbi">
    <div class="container-lista">
        @can('isMed')<div class="titolo"><h1>I tuoi pazienti</h1></div>@endcan
        @can('isAdmin')<div class="titolo"><h1>I pazienti @if($medico->genere == 'm') del dottor @else della dottoressa @endif {{ $medico->nome }} {{ $medico->cognome }} </h1></div>@endcan

        <table class="disturbi-table">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Nome</th>
                    <th>Cognome</th>
                    <th>Data di nascita</th>
      @can('isMed') <th>Visualizza</th> @endcan  
    @can('isAdmin') <th>Elimina</th> @endcan
                </tr>
            </thead>
            <tbody>
                @isset($pazienti)
                @foreach ($pazienti as $p)
                <tr class="elemento">
                    <td>{{ $p['paziente']->id }}</td>
                    <td>{{ $p['utente']->nome }}</td>
                    <td>{{ $p['utente']->cognome }}</td>
                    <td>{{ $p['utente']->data_di_nascita }}</td>
       @can('isMed')<td><a href="{{route('visualizza_CC', ['id' => $p['utente']->id])}}"><button class="modifica-btn">Cartella clinica</button></a></td> @endcan
     @can('isAdmin')<td><a onclick="confermaEliminazionePaziente(event, '{{ $p['utente']->nome }}', '{{ $p['utente']->cognome }}')" href="{{route('eliminaPaziente',['id' => $p['utente']->id])}}"><button class="elimina-btn">Elimina</button></a></td> @endcan
                </tr>
                @endforeach
                @endisset
            </tbody>
        </table>
    </div>
</div>
@endsection
