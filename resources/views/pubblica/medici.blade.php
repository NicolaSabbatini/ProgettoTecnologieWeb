@extends('layouts.layout')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/medici.css') }}">
@endpush

@section('content')
 <div class="medici-container">
    <div class='titolo'><h1>I nostri medici</h1></div>
     
    <div class="hero-image">
         <img src="{{asset('img/gruppo_dottori.jpg')}}" alt="I nostri medici">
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

    <div class="section medici-group">
        <h2>Neurologi</h2>
        <div class="medici-item">
            <img src="{{asset('img/diventare-medico.jpg')}}">
            <div class="medici-info">
                <h3>Dr. Mario Rossi</h3>
                <p>Neurologo</p>
                <p>Dr. Rossi si occupa di diagnosi e trattamento delle malattie del sistema nervoso.</p>
            </div>
        </div>
                
        <div class="medici-item">
            <img src="path/to/doctor2.jpg" alt="Doctor 2">
            <div class="medici-info">                    
                <h3>Dr.ssa Anna Bianchi</h3>
                <p>Neurologa</p>
                <p>Dr.ssa Bianchi è specializzata in malattie neurodegenerative.</p>
            </div>
        </div>
    </div>

    <div class="section medici-group">
        <h2>Fisioterapisti</h2>
        <div class="medici-item">
            <img src="path/to/doctor3.jpg" alt="Doctor 3">
            <div class="medici-info">
                <h3>Dr. Lorenzo De'Medici</h3>
                <p>Fisioterapista</p>
                <p>Dr. Verdi si occupa di riabilitazione fisica e motoria.</p>
            </div>
        </div>
                
        <div class="medici-item">
            <img src="path/to/doctor4.jpg" alt="Doctor 4">
            <div class="medici-info">
                <h3>Dr.ssa Laura Neri</h3>
                <p>Fisioterapista</p>
                <p>Dr.ssa Neri è specializzata in terapia manuale e riabilitazione sportiva.</p>
            </div>
        </div>
    </div>

            <!-- Aggiungere ulteriori sezioni per altri tipi di medici -->
</div>
@endsection