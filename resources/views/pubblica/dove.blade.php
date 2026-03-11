@extends('layouts.layout')

@section('title', 'Dove siamo')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/dove.css') }}">
    <link rel="stylesheet" href="{{ asset('css/chi.css') }}">
@endpush

@section('content')
 <div class="medici-container">
  
     
     <div>
        <h1>Le Nostre Strutture</h1>
        <p>La nostra clinica è dotata di strutture moderne e attrezzature all'avanguardia per garantire un ambiente sicuro e confortevole ai nostri pazienti. Offriamo:
        </p>
        <ol><b>
            <li>Sale di terapia personalizzate</li>
            <li>Palestra riabilitativa attrezzata</li>
            <li>Laboratorio di analisi del movimento</li>
            <li>Aree di riposo e recupero</li>
        </b></ol>
    </div>
     <div class="map-container">
            <h1>Dove siamo</h1>
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2889.9661520084105!2d13.514015076045814!3d43.58642135674756!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x132d81b836852bfd%3A0x5eb09bc4654d337a!2sUNIVPM%20Universit%C3%A0%20Politecnica%20delle%20Marche%20-%20Polo%20Montedago!5e0!3m2!1sen!2sit!4v1716721296759!5m2!1sen!2sit" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>

     <div>
            <h1 id="contact">Contatti</h1>
            <p>Per ulteriori informazioni o per prenotare una consulenza, non esitate a contattarci:</p>
            <ol>
                <li><b>Indirizzo:</b> Via Esempio, 123, Città, CAP</li>
                <li><b>Telefono:</b> +39 012 345 6789</li>
                <li><b>Email:</b> info@clinicadelmovimento.it</li>
            </ol>
            <p>Siamo qui per aiutarvi a ritrovare il vostro benessere e la vostra autonomia. Visitateci per scoprire come possiamo fare la differenza nella vostra vita.</p>
        </div>
        
    </div>
      

    

    

@endsection