@extends('layouts.layout')

@section('title', 'Aggiungi disturbo')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/aggiungi_disturbo_medico.css') }}">
@endpush

@section('content')
<div class="container-aggiungi-disturbo">
    <h1>Aggiungi disturbi al paziente</h1>
    <br>
    <form method="post" action="{{ route('aggiungi_disturbo_medico', ['id' => $id_utente]) }}">
    @csrf
    @foreach ($disturbo as $dist)
        <label>
            <input type="checkbox" name="disturbi[]" value="{{ $dist->id }}"> {{ $dist->nome }}
        </label>
    @endforeach
    @if ($errors->first('disturbi'))
        <ul class="errors">
            @foreach ($errors->get('disturbi') as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    @endif
    <button type="submit">Aggiungi</button>
    </form>
</div>
@endsection