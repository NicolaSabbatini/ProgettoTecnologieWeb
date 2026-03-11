@extends('layouts.layout')

@section('title', 'Login')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/area_riservata.css') }}">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
@endpush

@section('content')
<div class="container-login">
    <div class="login">
        {{ html()->form()->route('login')->class(['contact-form'])->open() }}
            <h1>Area riservata</h1>
            <div class="input-box">
                {{ html()->text('username')->placeholder('Username') }}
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
                @if ($errors->first('password'))
                    <ul class="errors">
                        @foreach ($errors->get('password') as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                @endif
                <i class='bx bxs-lock-alt' ></i>
            </div>
            {{ html()->submit('Accedi')->class(['btn']) }}
            <div class="register-link">
            <p>Non hai un account? <a href="{{route('register')}}">Registrati</a></p>
            </div>
        {{ html()->form()->close() }}
    </div>
</div>
@endsection
