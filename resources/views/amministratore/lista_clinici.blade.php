@extends('layouts.layout')

@section('title', 'Lista clinici')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/gestisci_disturbi.css') }}">
@endpush

@section('content')
<div class="container-disturbi">
    <div class="container-lista">


        <div class="titolo"><h1>Lista Clinici</h1></div>
        <div class="aggiungi"><a href="{{route('registra_medico.admin')}}"><button class="">Registra un clinico</button></a></div>
        <br>    
        
        <table class="disturbi-table">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Nome</th>
                    <th>Cognome</th>
                    <th>Ruolo</th>
                    <th>Specializzazione</th>
                    <th>Visualizza Pazienti</th>
                    <th>Modifica</th>
                    <th>Elimina</th>
                </tr>
            </thead>
            <tbody>
                @isset($medici)
                @foreach ($medici as $medico)
                <tr class="elemento">
                    <td>{{ $medico->idM }}</td>
                    <td>{{ $medico->nome }}</td>
                    <td>{{ $medico->cognome }}</td>
                    <td>{{ $medico->role }}</td>
                    <td>{{ $medico->specializzazione }}</td>
                    <td><a href="{{route('visualizza_pazienti.admin', ['id' => $medico->id])}}"><button class="registra-btn">Visualizza Pazienti</button></a></td>
                    <td><a href="{{route('modifica_medico.admin', ['id' => $medico->id])}}"><button class="modifica-btn">Modifica</button></a></td>
                    <td><form onsubmit = "confermaEliminazioneMedico(event, '{{ $medico->nome }}', '{{ $medico->cognome }}')" action="{{ route('elimina_medico.admin', ['id' => $medico->id]) }}" method="POST">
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


