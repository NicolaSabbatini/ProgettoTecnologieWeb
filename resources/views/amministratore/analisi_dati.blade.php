@extends('layouts.layout')

@section('title', 'Analisi dati')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/visualizza_clinici.css') }}">
    <link rel="stylesheet" href="{{ asset('css/gestisci_disturbi.css') }}">
@endpush

@section('content')

<div class="container-disturbi">
    <div class="container-lista">
        
    <table class="disturbi-table">
            <tbody>
                @isset($mediaPazienti)           
                <tr class="elemento">
                    <td><strong>Media dei pazienti seguiti da un clinico</strong></td>
                    <td class="descrizione">{{ $mediaPazienti }}</td>
                </tr>
                @endisset
            </tbody>
    </table>
        <br>
        <br>
        
        <table class="disturbi-table"> 
            
            <thead>
                <tr>
                    <th>Nome disturbo</th>
                    <th>Episodi totali registrati</th>
                        
                </tr>
            </thead>
            <tbody>
                
			@isset($nomeDisturbo)
            
            @foreach($nomeDisturbo as $key => $value)
                <tr class="elemento">
                    <td>{{ $value }}</td>
                    <td>@if (isset($conta[$key])) {{ $conta[$key] }} @endif </td>
                </tr>

           @endforeach
           @endisset     
            </tbody>
        </table>
    
        <br><!-- comment -->
        <br>
         <table class="disturbi-table"> 
            <thead>
                <tr>
                    <th>Id paziente</th>
                    <th>nome paziente</th>
                    <th>modifiche delle terapie subite</th>
                    <th>media episodi per disturbo</th>

                    
                        
                </tr>
            </thead>
             
             <tbody>
        	@isset($pazienti)
            @foreach($pazienti as $paziente)

         
                <tr class="elemento">
                    <td>{{$paziente->id}}</td>
                    <td>{{ $paziente->nome }} {{ $paziente->cognome}}</td>
                    <td>@if (isset($paziente->modifiche)) {{ $paziente->modifiche }}
                        @else 0 
                        @endif 
                    </td>
                    <td>{{$paziente->mediaEp}}</td>
                </tr>



                    
               


           @endforeach
           @endisset
           </tbody>
        </table>
    </div>
</div>

@endsection