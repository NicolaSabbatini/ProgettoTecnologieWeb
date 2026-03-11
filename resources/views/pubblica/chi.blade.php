@extends('layouts.layout')

@section('title', 'Chi siamo')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/chi.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dove.css') }}">
@endpush

@section('content')
<div class="cover styled-cover" style="background-image: url('{{ asset('img/cover.jpg') }}');">
        <div class="cover__text">
            <h1 id="who">CHI SIAMO</h1>
            <h3>Clinica del Movimento</h3>
            <p>La Clinica del Movimento è un centro specializzato nella diagnosi, trattamento e riabilitazione dei disturbi motori. 
                Con un team di esperti multidisciplinari, ci impegniamo a migliorare la qualità della vita dei nostri pazienti attraverso cure personalizzate e all'avanguardia.
            </p>
        </div>
    </div>
        
    <div class='cit'>
        <blockquote>
            
            <i>Giuro per Apollo medico e Asclepio e Igea e Panacea e per gli dèi tutti e per tutte le dee, chiamandoli a testimoni, che eseguirò, secondo le forze e il mio giudizio, questo giuramento e questo impegno scritto: [...]
            Regolerò il tenore di vita per il bene dei malati secondo le mie forze e il mio giudizio, mi asterrò dal recar danno e offesa [...]
            Con innocenza e purezza io custodirò la mia vita e la mia arte. [...]
            In qualsiasi casa andrò, io vi entrerò per il sollievo dei malati, e mi asterrò da ogni offesa e danno volontario, e fra l'altro da ogni azione corruttrice sul corpo delle donne e degli uomini, liberi e schiavi.
            Ciò che io possa vedere o sentire durante il mio esercizio o anche fuori dell'esercizio sulla vita degli uomini, tacerò ciò che non è necessario sia divulgato, ritenendo come un segreto cose simili.
            E a me, dunque, che adempio un tale giuramento e non lo calpesto, sia concesso di godere della vita e dell'arte, onorato degli uomini tutti per sempre; mi accada il contrario se lo violo e se spergiuro.
            </i>
        </blockquote>
    </div>
    <div class="hero">
        <div class="hero_text">
            <h1>Missione</h1>
            <p>La nostra missione è fornire trattamenti innovativi e di alta qualità per i disturbi motori, promuovendo il recupero e il benessere dei pazienti. 
                Ci dedichiamo alla ricerca continua e all'implementazione delle migliori pratiche terapeutiche per garantire risultati efficaci e sostenibili.
            </p>
        </div>
        <div class="hero__img">
            <img class="styled-image" src="{{ asset('img/aboutUs.jpg') }}" alt="About Us">
        </div>
    </div>
    
    <div>
        <h1>Il Nostro Team</h1>
        <p>Il nostro team è composto da professionisti altamente qualificati e appassionati, inclusi:</p>
        <b>
            <li>Neurologi</li>
            <li>Fisioterapisti</li>
            <li>Terapisti occupazionali</li>
            <li>Ortopedici</li>
            <li>Psicologi</li>
        </b>
        
        <p>Ognuno dei nostri specialisti lavora in sinergia per sviluppare piani di trattamento personalizzati, centrati sulle esigenze individuali dei pazienti.
        </p>
        <hr>
    </div>
    
    <div>
        <h1>I Nostri Servizi</h1>
        <p>Offriamo una vasta gamma di servizi per il trattamento dei disturbi motori, tra cui:</p>
        <ol>
            <li><b>Valutazione diagnostica completa:</b> Utilizziamo tecnologie avanzate per una diagnosi accurata.</li>
            <li><b>Terapie fisiche e riabilitazione:</b> Programmi su misura per migliorare la mobilità e la funzionalità.</li>
            <li><b>Trattamenti farmacologici:</b> Prescrizione e monitoraggio di terapie mediche.</li>
            <li><b>Supporto psicologico:</b> Consulenza per affrontare le sfide emotive associate ai disturbi motori.</li>
            <li><b>Consulenza nutrizionale:</b> Piani alimentari per supportare la salute e il recupero.</li>
        </ol>
        <hr>
    </div>
    
    <div>
        <h1>Perché Scegliere Noi</h1>
        <ol class="grid">
            <div class="col-25">
                <div class="card">
                    <div class="card__text">
                        <h2>Esperienza e Personalità</h2>
                        <p>Anni di esperienza nella cura dei disturbi motori</p>
                    </div>
                </div>
            </div>
            <div class="col-25">
                <div class="card">
                    <div class="card__text">
                        <h2>Approccio multidisciplinare</h2>
                        <p>Collaborazione tra vari specialisti per un trattamento completo</p>
                    </div>
                </div>
            </div>
            <div class="col-25">
                <div class="card">
                    <div class="card__text">
                        <h2>Tecnologia Avanzata</h2>
                        <p>Utilizzo delle ultime innovazioni in campo medico e riabilitativo</p>
                    </div>
                </div>
            </div>
            <div class="col-25">
                <div class="card">
                    <div class="card__text">
                        <h2>Cura Personalizzata</h2>
                        <p>Ogni paziente è unico, e così anche il suo percorso di cura</p>
                    </div>
                </div>
            </div>
        </ol>
    </div>

  
@endsection
