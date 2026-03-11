@extends('layouts.layout')

@section('title', 'Modifica dati')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/area_clinico.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
@endpush

@section('content')
<div class="container-clinico">
    <div class="benvenuto">
        <h1>Modifica dati</h1>
    </div>
    <div class="funzioni">
        <ul>
            <li>
                <div class="button-container">
                    <a href="{{route('modifica_dati_paziente')}}"><button><i class="fa-solid fa-pen-to-square"></i></button></a>
                    <p>Modifica dati anagrafici</p>
                </div>
            </li>
            <li>
                <div class="button-container">
                    <a href="{{route('modifica_password_paziente')}}"><button><i class="fa-solid fa-key"></i></button></a>
                    <p>Modifica password</p>
                </div>
            </li>
            </li>
        </ul>
    </div>
</div>
@endsection