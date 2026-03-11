@extends('layouts.layout')

@section('title', 'Area amministratore')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/area_amministratore.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
@endpush

@section('content')
<div class="container-clinico">
    <div class="benvenuto">
        <h1>Benvenuto<br>{{ Auth::user()->nome }} {{ Auth::user()->cognome }}</h1>
    </div>
    <div class="funzioni">
        <ul>
            <li>
                <div class="button-container">
                    <a href="{{route('lista_clinici')}}"><button><i class="fa-solid fa-user-doctor"></i></i></button></a>
                    <p>Lista clinici</p>
                </div>
            </li>
            <li>
                <div class="button-container">
                    <a href="{{route('visualizza_pazienti_admin')}}"><button><i class="fa-solid fa-users"></i></button></a>
                    <p>Lista pazienti</p>
                </div>
            </li>
            <li>
                <div class="button-container">
                    <a href="{{route('gestisci_disturbi')}}"><button><i class="fa-solid fa-users"></i></button></a>
                    <p>Gestisci disturbi</p>
                </div>
            </li>
            <li>
                <div class="button-container">
                    <a href="{{route('analisiDati')}}"><button><i class="fa-solid fa-chart-simple"></i></button></a>
                    <p>Analisi dati</p>
                </div>
            </li>
            <li>
                <div class="button-container">
                    <a href="{{route('faq_amministratore')}}"><button><i class="fa-solid fa-question"></i></button></a>
                    <p>Aggiorna FAQ</p>
                </div>
            </li>
            <li>
                <div class="button-container">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"><i class="fa-solid fa-right-from-bracket"></i></button>
                </form>
                <p>Esci</p>
                </div>
            </li>
        </ul>
    </div>
</div>
@endsection