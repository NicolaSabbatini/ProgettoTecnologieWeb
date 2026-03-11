@extends('layouts.layout')

@section('title', 'Modifica Medico')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/registrazione.css') }}">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
@endpush

@section('content')
<div class="container-login">
    <div class="login">
        <form onsubmit = "confermaModificaMedico(event, '{{ $medico->nome }}', '{{ $medico->cognome }}')" class="contact-form" method="post" action="{{ route('update_medico', ['id' => $medico->id]) }}">
            @csrf
            @method('PUT')

            <h1>Modifica Medico</h1>
            <div class="form-columns">
                <div class="column">
                    <div class="input-box">
                        <input type="text" id="nome" name="nome" value="{{ $medico->nome }}" placeholder="Inserisci il nome" required>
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
                        <input type="text" id="cognome" name="cognome" value="{{ $medico->cognome }}" placeholder="Inserisci il cognome" required>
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
                        <input type="date" id="data_di_nascita" name="data_di_nascita" value="{{ $medico->data_di_nascita }}" placeholder="Inserisci la data di nascita" required>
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
                        <select id="ruolo" name="ruolo" class="styled-select" required>
                            <option value="ruolo1" {{ $medico->ruolo == 'ruolo1' ? 'selected' : '' }}>Ruolo 1</option>
                            <option value="ruolo2" {{ $medico->ruolo == 'ruolo2' ? 'selected' : '' }}>Ruolo 2</option>
                            <option value="ruolo3" {{ $medico->ruolo == 'ruolo3' ? 'selected' : '' }}>Ruolo 3</option>
                        </select>
                        <label>Ruolo</label>
                        @if ($errors->first('ruolo'))
                            <ul class="errors">
                                @foreach ($errors->get('ruolo') as $message)
                                    <li>{{ $message }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                    <div class="input-box">
                        <select id="genere" name="genere" class="styled-select" required>
                            <option value="m" {{ $medico->genere == 'm' ? 'selected' : '' }}>Maschio</option>
                            <option value="f" {{ $medico->genere == 'f' ? 'selected' : '' }}>Femmina</option>
                        </select>
                        <label>Genere</label>
                        @if ($errors->first('genere'))
                            <ul class="errors">
                                @foreach ($errors->get('genere') as $message)
                                    <li>{{ $message }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                    <div class="input-box">
                        <input type="text" id="indirizzo" name="indirizzo" value="{{ $medico->indirizzo }}" placeholder="Inserisci l'indirizzo" required>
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
                        <select id="specializzazione" name="specializzazione" class="styled-select" required>
                            <option value="spec1" {{ $medico->specializzazione == 'spec1' ? 'selected' : '' }}>spec1</option>
                            <option value="spec2" {{ $medico->specializzazione == 'spec2' ? 'selected' : '' }}>spec2</option>
                            <option value="spec3" {{ $medico->specializzazione == 'spec3' ? 'selected' : '' }}>spec3</option>
                        </select>
                        <label>Specializzazione</label>
                        @if ($errors->first('specializzazione'))
                            <ul class="errors">
                                @foreach ($errors->get('specializzazione') as $message)
                                    <li>{{ $message }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                    <div class="input-box">
                        <input type="text" id="username" name="username" value="{{ $medico->username }}" placeholder="Inserisci l'username" required>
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
                        <input type="text" id="telefono" name="telefono" value="{{ $medico->telefono }}" placeholder="Inserisci il telefono" required>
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
                        <input type="email" id="email" name="email" value="{{ $medico->email }}" placeholder="Inserisci l'email" required>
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
            <button type="submit" class="btn">Modifica Medico</button>
        </form>
    </div>
</div>
@endsection
