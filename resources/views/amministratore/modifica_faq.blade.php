@extends('layouts.layout')

@section('title', 'Modifica FAQ')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/insert_nuova_faq.css') }}">
@endpush

@section('content')
    <div class="container-nuova-faq">
        <form onsubmit = "confermaModificaFaq(event)" class="contact-form" id="addFaq" name="addFaq" enctype="multipart/form-data" method="post" action="{{ route('modifica_faq', ['id' => $faq->id])  }}">
            @csrf
            @method('PUT')
            <h1>Modifica faq</h1>

            <div class="primo-campo">
                <label for="domanda">domanda:</label>
                <input type="text" id="domanda" name="domanda" value="{{$faq->domanda}}">
                @if ($errors->has('domanda'))
                    <ul class="errors">
                        @foreach ($errors->get('domanda') as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
            <br>
            <div class="secondo-campo">
                <label for="risposta">risposta:</label>
                <textarea name="risposta" id="risposta">{{$faq->risposta}}</textarea>
                @if ($errors->has('risposta'))
                    <ul class="errors">
                        @foreach ($errors->get('risposta') as $message)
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