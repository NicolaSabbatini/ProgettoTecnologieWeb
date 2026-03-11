@extends('layouts.layout')

@section('title', 'FAQ')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/faq.css') }}">
@endpush

@section('content')
      

    <div class="grid-container">
        @isset($faq)
        @foreach ($faq as $tre)
            <div class="container-faq">
                <h3>{{$tre->domanda }}</h3>
                <hr>
                <p>{{$tre->risposta }}</p>
            </div>
        @endforeach
           @endisset()
    </div>
    
@endsection