@extends('layouts.layout')

@section('title', 'Modifica disturbo')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/insert_nuova_faq.css') }}">
@endpush

@section('content')
    <div class="container-nuova-faq">
    @isset($disturbo)
        <form onsubmit = "confermaModificaDisturbo(event)" class="contact-form" method="post" action="{{ route('modifica_disturbo', ['id' => $disturbo->id])  }}">
            @csrf
            @method('PUT')
            <h1>Modifica disturbo</h1>

            <div class="primo-campo">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" value="{{ $disturbo->nome }}">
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
                <textarea name="descrizione" id="descrizione">{{ $disturbo->descrizione }}</textarea>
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
        @endisset
    </div>
@endsection
