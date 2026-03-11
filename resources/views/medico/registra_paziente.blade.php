@extends('layouts.layout')

@section('title', 'Registra paziente')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/registra_paziente.css') }}">
@endpush

@section('content')
    <div class="register-patient-container">                                   <!--TRADURRE IN SPATIE HTML (NON OBBLIGATORIO)-->
        <form method="POST" action="{{ route('registra_paziente') }}">
            @csrf
            <h1>Registrazione Paziente</h1>

            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome">
            @if ($errors->first('nome'))
                <ul class="errors">
                    @foreach ($errors->get('nome') as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif
            
            <label for="cognome">Cognome:</label>
            <input type="text" id="cognome" name="cognome">
            @if ($errors->first('cognome'))
                <ul class="errors">
                    @foreach ($errors->get('cognome') as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif
            
            <label for="data_di_nascita">Data di Nascita:</label>
            <input type="date" id="data_di_nascita" name="data_di_nascita">
            @if ($errors->first('data_di_nascita'))
                <ul class="errors">
                    @foreach ($errors->get('data_di_nascita') as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif
            
            <label for="genere">Genere:</label>
            <select id="genere" name="genere">
                <option value="maschio">Maschio</option>
                <option value="femmina">Femmina</option>
                <option value="altro">Altro</option>
            </select>
            
            <label for="indirizzo">Indirizzo:</label>
            <input type="text" id="indirizzo" name="indirizzo">
            @if ($errors->first('indirizzo'))
                <ul class="errors">
                    @foreach ($errors->get('indirizzo') as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif
            
            <label for="telefono">Telefono:</label>
            <input type="tel" id="telefono" name="telefono">
            @if ($errors->first('telefono'))
                <ul class="errors">
                    @foreach ($errors->get('telefono') as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif
            
            <label for="email">E-mail:</label>
            <input type="email" id="email" name="email">
            @if ($errors->first('email'))
                <ul class="errors">
                    @foreach ($errors->get('email') as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif
            
            <label for="disturbi">Disturbi Motori:</label>
            <div id="disturbi" name="disturbi" class="checkbox-container">
                @isset($disturbo)
                @foreach ($disturbo as $dist)
                    <label>
                        <input type="checkbox" name="disturbi[]" value="{{ $dist->id }}"> {{ $dist->nome }}
                    </label>
                @endforeach
                @endisset
                @if ($errors->first('disturbi'))
                    <ul class="errors">
                        @foreach ($errors->get('disturbi') as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>


            <label for="username">Username:</label>
            <input type="text" id="username" name="username">
            @if ($errors->first('username'))
                            <ul class="errors">
                                @foreach ($errors->get('username') as $message)
                                    <li>{{ $message }}</li>
                                @endforeach
                            </ul>
                        @endif
            
            <label for="password">Password:</label>
            <input type="password" id="password" name="password">
            @if ($errors->first('password'))
                <ul class="errors">
                    @foreach ($errors->get('password') as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif

            <label for="password_confirmation">Conferma Password:</label>
            <input type="password" id="password_confirmation" name="password_confirmation">
            @if ($errors->first('password_confirmation'))
                <ul class="errors">
                    @foreach ($errors->get('password_confirmation') as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif
            
            <div class="button-container">
                <button type="submit">Registra Paziente</button>
            </div>
        </form>
    </div>
@endsection
