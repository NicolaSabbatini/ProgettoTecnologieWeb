@extends('layouts.layout')

@section('title', 'Aggiungi disturbo')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/insert_nuova_faq.css') }}">
@endpush

@section('content')
    <div class="container-nuova-faq">
        <form class="contact-form" method="post" action="{{ route('aggiungi_disturbo')}}">
            @csrf
            <h1>Aggiungi disturbo</h1>

            <div class="primo-campo">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome">
                @if ($errors->has('nome'))
                    <ul class="errors">
                        @foreach ($errors->get('nome') as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
            <br>
            <div class="secondo-campo">
                <label for="descrizione">Descrizione:</label>
                <textarea name="descrizione" id="descrizione"></textarea>
                @if ($errors->has('descrizione'))
                    <ul class="errors">
                        @foreach ($errors->get('descrizione') as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
            
            <div class="button-container">
                <button type="submit">Conferma</button>
            </div>
        </form>
    </div>
@endsection