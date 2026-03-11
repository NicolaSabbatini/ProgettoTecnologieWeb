<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Home')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
	<script src="{{ asset('js/confermaEliminazione_o_Modifica.js') }}"></script>
    @stack('styles')
</head>
<body>
    <div class="container">
        <header>

            <div class="top">
            <ul>
                <li><a href="{{route('public')}}"><img src="{{ asset('img/Logo.png') }}" alt="Logo"></a></li>
                <li><a href="{{route('public')}}"><img src="{{ asset('img/Logo scritta.png') }}" alt="Titolo" class="logo-scritta"></a></li>
                @can('isAdmin')
                <li><a href="{{ route('admin') }}"><span>Area riservata</span></a></li>
                @endcan
                @can('isUser')
                    <li><a href="{{ route('user') }}"><span>Area riservata</span></a></li>
                @endcan
                @can('isMed')
                    <li><a href="{{ route('med') }}"><span>Area riservata</span></a></li>
                @endcan
                @guest
                    <li><a href="{{ route('login') }}"><span>Log in</span></a></li>  
                @endguest
            </ul>
            </div>

            <nav>
                <div class="navbar">
                    <ul>
                        <li><a href="{{route('public')}}">Home</a></li>
                        <li><a href="{{route('chi')}}">Chi siamo?</a></li>
                        <li><a href="{{route('dove')}}">Dove siamo?</a></li>
                        <li><a href="{{route('faq')}}">FAQ</a></li>
                        <li><a href="{{ asset('docs/documentazione.pdf') }}" target="_blank">Documentazione</a></li>
                    </ul>
                </div>
            </nav>
        </header>

        <div class="contenuto">
            @yield('content')
        </div>

        <footer>
            <div class="senza-copyright">
                <div class="about-us">
                    <h2>About us</h2>
                    <p>Benvenuti in <span class="nome">Medical Healthcare</span>, la tua piattaforma di telemedicina dedicata ai disturbi motori.
                        La nostra missione è migliorare la qualità della vita delle persone con disturbi motori offrendo servizi medici specialistici e 
                        personalizzati direttamente a casa tua.</p>
                    <ul>
                        <li><a href="https://www.facebook.com" target="_blank"><img src="{{ asset('img/facebook.png') }}" alt="Facebook"></a></li>
                        <li><a href="https://www.instagram.com" target="_blank"><img src="{{ asset('img/instagram.png') }}" alt="Instagram"></a></li>
                        <li><a href="https://www.x.com" target="_blank"><img src="{{ asset('img/twitter.png') }}" alt="X"></a></li>
                    </ul>
                </div>
                <div class="orari">
                    <h2>Orari di apertura</h2>
                    <ul>
                        <li>Lunedì <span>08:00 - 18:00</span></li>
                        <li>Martedì <span>08:00 - 18:00</span></li>
                        <li>Mercoledì <span>08:00 - 13:00</span></li>
                        <li>Giovedì <span>08:00 - 18:00</span></li>
                        <li>Venrdì <span>08:00 - 18:00</span></li>
                        <li>Sabato <span>14:00 - 18:00</span></li>
                        <li>Domenica <span>Chiuso</span></li>
                    </ul>
                </div>
                <div class="link-utili">
                    <h2>Link utili</h2>
                    <ul>
                        <li><a href="{{route('public')}}">Home</a></li>
                        <li><a href="{{route('chi')}}">Chi siamo</a></li>
                        <li><a href="{{route('dove')}}">Dove siamo</a></li>
                        <li><a href="{{route('dove')}}#contact">Contatti</a></li>
                        <li><a href="{{route('faq')}}">FAQ</a></li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                <p>© Copyright 2024  |  Tutti i diritti sono riservati</p>
            </div>
        </footer>
    </div>
</body>
</html>
