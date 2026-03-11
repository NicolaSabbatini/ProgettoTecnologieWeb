@extends('layouts.layout')

@section('title', 'Area paziente')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/area_clinico.css') }}">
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
                    <a href="{{route('modifica_dati')}}"><button><i class="fa-solid fa-pen-to-square"></i></button></a>
                    <p>Modifica dati</p>
                </div>
            </li>
            <li>
                <div class="button-container">
                    <a href="{{route('visualizza_CC_Paziente')}}"><button><i class="fa-solid fa-folder-open"></i>@if($terapia) @if(!$terapia->visto)<span class="notification-dot"><i class="fa-solid fa-bell"></i></span>@endif @endif</button></a>
                    <p>Cartella clinica</p>
                </div>
            </li>
            <li>
                <div class="button-container">
                    <a href="{{route('lista_episodi')}}"><button><i class="fa-solid fa-plus"></i></button></a>
                    <p>Gestisci episodi</p>
                </div>
            </li>
            <li>
                <div class="button-container">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button><i class="fa-solid fa-right-from-bracket"></i></button>
                    </form>
                    <p>Esci</p>
                </div>
            </li>
        </ul>
    </div>
</div>
@endsection