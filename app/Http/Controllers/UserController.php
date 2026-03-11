<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use App\Models\Terapia;
use App\Models\Paziente;
use App\Models\Disturbo;
use App\Models\Disturbo_paziente;
use App\Models\Episodi;
use Carbon\Carbon;



class UserController extends Controller
{

    public function __construct() {
        $this->middleware('can:isUser');
    }

    public function index(): View {
        $user = Auth::user()->paziente->id;
        $terapia = Terapia::where('id_paziente', $user)->first();
        
        return view('paziente/area_paziente', ['terapia' => $terapia]);
    }

    public function showmodificaDatiAnagrafici(): View {
        return view('/paziente/modifica_dati_paziente');
    }

    public function showModificaDati(): View {
        return view('/paziente/modifica_dati');
    }

    public function showModificaPassword(): View {
        return view('/paziente/modifica_password_paziente');
    }

    public function modificaDatiAnagrafici(Request $request): RedirectResponse {
        $user = Auth::user();

        $request->validate([
            'nome' => ['required', 'string', 'max:16'],
            'cognome' => ['required', 'string', 'max:16'],
            'data_di_nascita' => ['required', 'date', 'before:' . Carbon::now()->subYears(18)->format('d-m-Y')],
            'genere' => ['required', 'string', 'max:255'],
            'indirizzo' => ['required', 'string', 'max:255'],
            'telefono' => ['required', 'string', 'max:10', 'unique:utenti,telefono,' . $user->id],  //per permettere di lasciarli invariati
            'email' => ['required', 'string', 'email', 'max:255', 'unique:utenti,email,' . $user->id],
        ]);

        $user = Auth::user();

        $user->update([                         //dà errore ma funziona boh
            'nome' => $request->nome,
            'cognome' => $request->cognome,
            'data_di_nascita' => $request->data_di_nascita,
            'genere' => $request->genere,
            'indirizzo' => $request->indirizzo,
            'telefono' => $request->telefono,
            'email' => $request->email,
        ]);

        return redirect()->route('user');
    }

    public function modificaPassword(Request $request): RedirectResponse {
        $request->validate([
            'vecchia_password' => ['required'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        if (!Hash::check($request->input('vecchia_password'), auth()->user()->password)) {
            return redirect()->back()->withErrors(['vecchia_password' => 'La vecchia password non è corretta']);
        }        

        $user = auth()->user();
        $user->password = Hash::make($request->input('password'));
        $user->save();      //funziona

        return redirect()->route('user');
    }
    
    public function visualizzaCartellaClinica(): View {
        
        $paziente = Auth::user();
        $a = Paziente::where('id_utente', $paziente->id)->pluck('id')->first();
        $dis = Disturbo_paziente::where('id_paziente', $a)->pluck('id_disturbo');
        $disturbi = Disturbo::whereIn('id', $dis)->get();
        $terapia = Terapia::where('id_paziente', $a)->first();
        if($terapia){
            $terapy = Terapia::findOrFail($terapia->id);
            $terapy->update([
                'visto' => true,
            ]);
        }
        $dis2 = Disturbo_paziente::where('id_paziente', $a)->whereIn('id_disturbo', $dis)->pluck('id');
        
        $episodi = Episodi::whereIn('id_disturbo', $dis2)->get();
        foreach($episodi as $episodio){
             $nome = Disturbo_paziente::where('id', $episodio->id_disturbo)->pluck('id_disturbo');
             $nomeDis = Disturbo::where('id', $nome)->pluck('nome')->first();
             $episodio->nome = $nomeDis;
            
        }
        $paziente->idP = $a;
        return view('cartella_clinica', ['paziente' => $paziente, 'terapia' => $terapia, 'disturbi' => $disturbi, 'episodi' => $episodi]);
    }
    
    public function listaEpisodi(): View {
        $idP = Auth::user()->paziente->id;
        $idDis = Disturbo_paziente::where('id_paziente', $idP)->pluck('id');
        
        $episodi = Episodi::whereIn('id_disturbo', $idDis)->get();
        foreach($episodi as $episodio){
            $dis = Disturbo_paziente::where('id', $episodio->id_disturbo)->pluck('id_disturbo')->first();
            $disturbo = Disturbo::where('id', $dis)->pluck('nome')->first();
            $episodio->nome = $disturbo;
        }
        $episodi = $episodi->sortBy('nome');
        $episodi = $episodi->values()->all();
        return view('paziente/lista_episodi', ['episodi' => $episodi]);
    }
    
    public function deleteEpisodio($id): RedirectResponse {
        $episodio = Episodi::findOrFail($id);
        $episodio->delete();
        
        return redirect()->route('lista_episodi');
    }
    
    public function addEpisodio(): View {
        $idP = Auth::user()->paziente->id;
        $idDis = Disturbo_paziente::where('id_paziente', $idP)->pluck('id_disturbo');
        $disturbi = Disturbo::whereIn('id', $idDis)->pluck('nome');
        
        return view('paziente/aggiungi_episodio', ['disturbi' => $disturbi]);
    }
    
   
    public function storeEpisodio(Request $request) {
        $request->validate([
            'disturbo' => 'required|string',
            'data_e_ora' => 'required|date|before:now',
            'durata' => 'required|integer|max:600',
            'intensità' => 'required|integer|between:1,10',
        ]);
    
        $idPaz = Auth::user()->paziente->id;
        $idDis = Disturbo::where('nome', $request->disturbo)->pluck('id')->first();
        $DisPaz = Disturbo_paziente::where('id_disturbo', $idDis)->where('id_paziente', $idPaz)->pluck('id')->first();
    
        // Crea un nuovo episodio associato all'id del disturbo fornito
        $episodio = new Episodi;
        $episodio->id_disturbo = $DisPaz;
        $episodio->data_e_ora = $request->data_e_ora;
        $episodio->durata = $request->durata;
        $episodio->intensità = $request->intensità;
    
        $episodio->save();
    
        return redirect()->route('user')->with('success', 'Dati acquisiti correttamente.');
    }
    
    
    
     
}