@extends('layouts.layout')

@section('title', 'Gestisci disturbi')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/gestisci_disturbi.css') }}">
@endpush

@section('content')
<div class="container-disturbi">
    <div class="container-lista">
        <h1>Disturbi</h1>
        <table class="disturbi-table">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Descrizione</th>
                    <th>Azioni</th>
                </tr>
            </thead>
            <tbody>
                @isset($disturbo)
                @foreach ($disturbo as $disturbo)
                <tr class="elemento">
                    <td><strong>{{ $disturbo->nome }}</strong></td>
                    <td class="descrizione">{{ $disturbo->descrizione }}</td>
                    <td>
                    <a href="{{ route('modifica_disturbo', ['id' => $disturbo->id]) }}" class="modifica">
                        <button class="modifica-btn">Modifica</button>
                    </a>
                    <form onsubmit = "confermaEliminazioneDisturbo(event)", action="{{route('elimina_disturbo', ['id' => $disturbo->id])}}" method="POST">
                    @csrf
                    @method('DELETE')
                    <a href="" class="elimina"><button type="submit" class="elimina-btn">Elimina</button></a>
                </form>    
                    </td>
                </tr>
                @endforeach
                @endisset
            </tbody>
        </table>
    </div>
    <div class="aggiungi">
        <a href="{{route('aggiungi_disturbo')}}"><button>Aggiungi disturbo</button></a>
    </div>
</div>
@endsection
