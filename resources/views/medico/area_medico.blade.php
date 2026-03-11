@extends('layouts.layout')

@section('title', 'Area Medico')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/area_clinico.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
@endpush

@section('content')
<div class="container-clinico">
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
    <div class="benvenuto">
        <h1>Benvenuto<br>{{ Auth::user()->nome }} {{ Auth::user()->cognome }}</h1>
    </div>
    <div class="funzioni">
        <ul>
            <li>
                <div class="button-container">
                    <a href="{{route('modifica_password_medico')}}"><button><i class="fa-solid fa-key"></i></button></a>
                    <p>Modifica password</p>
                </div>
            </li>
            <li>
                <div class="button-container">
                    @isset($disturbo)
                    @if($disturbo->isEmpty())
                    <a onclick="disturbiVuoto(event)" href="{{route('registra_paziente')}}"><button><i class="fa-solid fa-plus"></i></button></a>
                    @else
                    <a href="{{route('registra_paziente')}}"><button><i class="fa-solid fa-plus"></i></button></a>
                    @endif
                    @endisset
                    <p>Registra nuovo<br>paziente</p>
                </div>
            </li>
            <li>
                <div class="button-container">
                    <a href="{{route('lista_pazienti')}}"><button><i class="fa-solid fa-users"></i></button></a>
                    <p>I tuoi pazienti</p>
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
