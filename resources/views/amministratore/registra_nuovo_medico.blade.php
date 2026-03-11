@extends('layouts.layout')

@section('title', 'Registrazione Medico')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/registrazione.css') }}">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
@endpush

@section('content')
<div class="container-login">
    <div class="login">
        {{ html()->form()->route('store_medico.admin')->class(['contact-form'])->open() }}
            @csrf   
            <!--@csrf altrimenti non parte il form boh perchè, al prof non serviva-->
            <h1>Registrazione</h1>
            <div class="form-columns">
                <div class="column">
                    <div class="input-box">
                        {{ html()->text('nome')->placeholder('Nome') }}
                        <label>Nome</label>
                        @if ($errors->first('nome'))
                            <ul class="errors">
                                @foreach ($errors->get('nome') as $message)
                                    <li>{{ $message }}</li>
                                @endforeach
                            </ul>
                        @endif
                        <i class='bx bxs-user'></i>
                    </div>
                    <div class="input-box">
                        {{ html()->text('cognome')->placeholder('Cognome') }}
                        <label>Cognome</label>
                        @if ($errors->first('cognome'))
                            <ul class="errors">
                                @foreach ($errors->get('cognome') as $message)
                                    <li>{{ $message }}</li>
                                @endforeach
                            </ul>
                        @endif
                        <i class='bx bxs-user'></i>
                    </div>
                    <div class="input-box">
                        {{ html()->date('data_di_nascita') }}
                        <label>Data di nascita</label>
                        @if ($errors->first('data_di_nascita'))
                            <ul class="errors">
                                @foreach ($errors->get('data_di_nascita') as $message)
                                    <li>{{ $message }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                    <div class="input-box">
                        {{ html()->select('ruolo', ['ruolo1' => 'Ruolo 1', 'ruolo2' => 'Ruolo 2', 'ruolo3' => 'Ruolo 3'])->class(['styled-select']) }}
                        <label>Ruolo</label>
                    </div>
                    <div class="input-box">
                        {{ html()->select('genere', ['m' => 'Maschio', 'f' => 'Femmina'])->class(['styled-select']) }}
                        <label>Genere</label>
                    </div>
                    <div class="input-box">
                        {{ html()->text('indirizzo')->placeholder('Indirizzo') }}
                        <label>Indirizzo</label>
                        @if ($errors->first('indirizzo'))
                            <ul class="errors">
                                @foreach ($errors->get('indirizzo') as $message)
                                    <li>{{ $message }}</li>
                                @endforeach
                            </ul>
                        @endif
                        <i class='bx bxs-home'></i>
                    </div>
                </div>
                <div class="column">
                    <div class="input-box">
                        {{ html()->select('specializzazione', ['spec1' => 'spec1', 'spec2' => 'spec2', 'spec3' => 'spec3'])->class(['styled-select']) }}
                        <label>Specializzazione</label>
                    </div>
                    <div class="input-box">
                        {{ html()->text('username')->placeholder('Username') }}
                        <label>Username</label>
                        @if ($errors->first('username'))
                            <ul class="errors">
                                @foreach ($errors->get('username') as $message)
                                    <li>{{ $message }}</li>
                                @endforeach
                            </ul>
                        @endif
                        <i class='bx bxs-user'></i>
                    </div>
                    <div class="input-box">
                        {{ html()->password('password')->placeholder('Password') }}
                        <label>Password</label>
                        @if ($errors->first('password'))
                            <ul class="errors">
                                @foreach ($errors->get('password') as $message)
                                    <li>{{ $message }}</li>
                                @endforeach
                            </ul>
                        @endif
                        <i class='bx bxs-lock-alt'></i>
                    </div>
                    <div class="input-box">
                        {{ html()->password('password_confirmation')->placeholder('Conferma Password') }}
                        <label>Conferma Password</label>
                        @if ($errors->first('password_confirmation'))
                            <ul class="errors">
                                @foreach ($errors->get('password_confirmation') as $message)
                                    <li>{{ $message }}</li>
                                @endforeach
                            </ul>
                        @endif
                        <i class='bx bxs-lock-alt'></i>
                    </div>
                    <div class="input-box">
                        {{ html()->text('telefono')->placeholder('Telefono') }}
                        <label>Telefono</label>
                        @if ($errors->first('telefono'))
                            <ul class="errors">
                                @foreach ($errors->get('telefono') as $message)
                                    <li>{{ $message }}</li>
                                @endforeach
                            </ul>
                        @endif
                        <i class='bx bxs-phone'></i>
                    </div>
                    <div class="input-box">
                        {{ html()->email('email')->placeholder('Email') }}
                        <label>Email</label>
                        @if ($errors->first('email'))
                            <ul class="errors">
                                @foreach ($errors->get('email') as $message)
                                    <li>{{ $message }}</li>
                                @endforeach
                            </ul>
                        @endif
                        <i class='bx bxs-envelope'></i>
                    </div>
                </div>
            </div>
            {{ html()->submit('Registrati')->class(['btn']) }}
        {{ html()->form()->close() }}
    </div>
</div>

@endsection
