@extends('layouts.layout')

@section('title', 'Modifica password')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/area_riservata.css') }}">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
@endpush

@section('content')
<div class="container-login">
    <div class="login">
        <form onsubmit = "confermaModificaPassword(event)" class="contact-form" method="post" action="{{ route('modifica_password_medico') }}">
            @csrf
            
            <h1>Modifica password</h1>

            <div class="input-box">
                {{ html()->password('vecchia_password')->placeholder('Vecchia password') }}
                <i class='bx bxs-lock-alt'></i>
                @if ($errors->has('vecchia_password'))
                    <ul class="errors">
                        @foreach ($errors->get('vecchia_password') as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="input-box">
                {{ html()->password('password')->placeholder('Nuova password') }}
                <i class='bx bxs-lock-alt'></i>
                @if ($errors->has('password'))
                    <ul class="errors">
                        @foreach ($errors->get('password') as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="input-box">
                {{ html()->password('password_confirmation')->placeholder('Conferma password') }}
                <i class='bx bxs-lock-alt'></i>
                @if ($errors->has('password_confirmation'))
                    <ul class="errors">
                        @foreach ($errors->get('password_confirmation') as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>

            {{ html()->submit('Conferma')->class(['btn']) }}
        </form>
    </div>
</div>
@endsection
