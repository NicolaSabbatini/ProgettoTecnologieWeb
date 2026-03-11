@extends('layouts.layout')

@section('title', 'Gestione FAQ')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/faq_amministratore.css') }}">
@endpush

@section('content')
      

    <div class="grid-container">
        @isset($faq)
            @foreach ($faq as $tre)
                <a href="{{ route('faq_singola', ['id' => $tre->id]) }}">
                    <div class="container-faq">
                        <h3>{{$tre->domanda }}</h3>
                        <hr>
                        <p>{{$tre->risposta }}</p>
                    </div>
                </a>
            @endforeach
        @endisset()
    </div>
    <div class="button-container">
                <a href="{{route('newfaq')}}"><button type="submit">Aggiungi nuova FAQ</button></a>
    </div>
    
@endsection