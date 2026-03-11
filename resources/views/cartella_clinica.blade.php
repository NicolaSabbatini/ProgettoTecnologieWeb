@extends('layouts.layout')

@section('title', 'Cartella clinica')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/cartella_clinica.css') }}">
@endpush

@section('content')
@can('isMed')<div class="tit">Cartella Clinica di {{ $paziente->nome }} {{ $paziente->cognome }}</div><br>@endcan
@can('isUser')<div class="tit">La tua Cartella Clinica</div><br>@endcan

<div class="con">
    <div class="sidebar">
        
        <ul>
            <li>Paziente n°: {{ $paziente->idP }}</li>
            <li>
                
                <ul>
                    <li>Nome: <span>{{ $paziente->nome }}  {{ $paziente->cognome }}</span></li>
                    <li>Data di nascita: {{ $paziente->data_di_nascita }}</li>
                    <li>Genere: {{ $paziente->genere }}</li>
                    <li>Indirizzo: {{ $paziente->indirizzo }}</li>
                    <li>Telefono: {{ $paziente->telefono }}</li>
                    <li>Email: {{ $paziente->email }}</li><br>
                    <li class="disturbi"><div class="intestazione">Disturbi:</div>   
                        <div class="elenco">
                                <ul>
                                    @foreach ($disturbi as $disturbo)
                                        <li> - {{$disturbo->nome }}</li><br>
                                    @endforeach
                                </ul>
                        </div>
                    </li>
                </ul>
            </li>
        </ul>
        <br>
        @can('isMed')<a href="{{ route('aggiungi_disturbo_medico', ['id' => $paziente->id]) }}"><button>Aggiungi disturbo</button></a>@endcan
    </div>
    <div class="content">
        <div class="epi_dis">
            
@can('isMed')<div class="filtro">
                <form method="GET" action="{{ route('filtra_disturbi', ['idP' => $paziente->id]) }}">
                    @csrf
                    <div class="element">
                    <label for="tipo_disturbo">Tipo di Disturbo:</label>
                    <select id="tipo_disturbo" name="tipo_disturbo">
                        <option value="">Tutti</option>
                        @foreach($disturbi as $disturbo)
                            <option value="{{ $disturbo->id }}">{{ $disturbo->nome }}</option>
                        @endforeach
                    </select>
                    </div>
                    <div class ="element">
                    <label for="intensita_min">Intensità Minima:</label>
                    <input type="number" id="intensita_min" name="intensita_min" min="1" max="10">
                    </div>
                    <div class="element">
                    <label for="intensita_max">Intensità Massima:</label>
                    <input type="number" id="intensita_max" name="intensita_max" min="1" max="10">
                    </div>
                    <div class="element">
                    <button type="submit">Filtra</button>
                    </div>
                </form>
            </div>
            @endcan
            <div class="episodi">
                <h2>Episodi di disturbo</h2><br>
            @if($episodi->isEmpty())
                <h4>Nessun episodio trovato.</h4>
            @else
            <table class="disturbi-table">
                <thead>
                <tr>
                    
                    <th>Tipo di disturbo</th>
                    <th>Data e orario dell'episodio</th>
                    <th>Durata</th>
                    <th>Intensità</th>
                    
                </tr>
            </thead>
            <tbody>
                @foreach($episodi as $episodio)
                <tr class="elemento">
                    <td>{{ $episodio->nome }}</td>
                    <td>{{ $episodio->data_e_ora }}</td>
                    <td>{{ $episodio->durata }}</td>
                    <td>{{ $episodio->intensità }}</td>
                </tr>
                @endforeach    
            </tbody>
            </table>     
            @endif
            </div>
        </div>
        <div class="terapia">
            <div class='desc_terapia'>
                
                <h2>Terapia prescritta</h2>
                @if($terapia)
                <div class="terapia-container">
               
                    <h3>{{ $terapia->nome }}</h3>
             
                    <p> {{ $terapia->descrizione }}</p>
                
           
                </div>
                @else 
                <h4>Terapia non ancora prescritta</h4>
                @endif
            </div>
            
            @can('isMed')
            <div class='bottoni_terapia'>
                <div class="bottone">
                    @if(!$terapia)
                        <a href="{{route('aggiungi_terapia', ['id' => $paziente->id])}}"><button type="submit">Aggiungi nuova terapia</button></a>
                    @else
                        <a href="{{ route('modifica_terapia', ['idTerapia' => $terapia->id ] ) }}"><button type="submit">Modifica terapia</button></a>
                        
                    @endif
                </div>

            </div>
            @endcan
        </div>
            
    </div>
        

</div>

  
@endsection