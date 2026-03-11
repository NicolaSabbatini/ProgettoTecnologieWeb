@extends('layouts.layout')

@section('title', 'Singola FAQ')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/faq_singola.css') }}">
@endpush

@section('content')
    <div class="container-supporto">
        <div class="container-faq-singola">
            <h3>{{ $faq->domanda }}</h3>
            <hr>
            <p>{{ $faq->risposta }}</p>
            <div class="bottoni">
                <a href="{{ route('modifica_faq', ['id' => $faq->id])}}"><button type="submit" class="btn">Modifica FAQ</button></a>
                <form onsubmit = "confermaEliminazioneFaq(event)" action="{{ route('elimina_faq', ['id' => $faq->id]) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn">Elimina FAQ</button>
                </form>
            </div>
        </div>
    </div>
@endsection