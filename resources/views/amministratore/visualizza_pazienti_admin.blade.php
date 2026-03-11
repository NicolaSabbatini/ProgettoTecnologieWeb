@extends('layouts.layout')

@section('title', 'Lista pazienti')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/gestisci_disturbi.css') }}">
@endpush


@section('content')

<div class="container-disturbi">
    <div class="container-lista">
        
        <div class="titolo"><h1>Lista Pazienti </h1></div>

        <table class="disturbi-table">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Nome</th>
                    <th>Cognome</th>
                    <th>Data di nascita</th>
                    <th>Elimina</th> 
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
                    <td>
                        <a 
                            onclick="confermaEliminazionePaziente(event, '{{ $p['utente']->nome }}', '{{ $p['utente']->cognome }}')" 
                            href="{{ route('eliminaPaziente', ['id' => $p['utente']->id]) }}">
                            Elimina
                        </a>
                    </td>
                </tr>
                @endforeach
                @endisset
            </tbody>
        </table>
    </div>
</div>
@endsection

