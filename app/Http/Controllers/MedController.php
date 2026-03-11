<?php

namespace App\Http\Controllers;

use App\Models\Disturbo;
use App\Models\Episodi;
use App\Models\Disturbo_paziente;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use App\Http\Requests\newTerapyRequest;
use App\Models\User;
use App\Models\Terapia;
use Illuminate\Support\Facades\Hash;
use App\Models\Paziente;
use App\Models\Pazienti_medici;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Events\Registered;
use Carbon\Carbon;

class MedController extends Controller
{
    public function __construct() {
        $this->middleware('can:isMed');
    }

    public function index(): View {
        $disturbo = Disturbo::all();

        return view('medico/area_medico')->with('disturbo', $disturbo);
    }

    public function showListaPazienti(): View {
        $a = Pazienti_medici::where('id_medico', Auth::user()->medico->id)->get();
        $b = $a->pluck('id_paziente');
        $c = Paziente::whereIn('id', $b)->get();
        $d = $c->pluck('id_utente');
        $e = User::whereIn('id', $d)->get();
    
        // Mappare i pazienti con gli ID paziente in un unico array associativo
        $pazienti = $e->map(function ($utente) use ($c) {
            $paziente = $c->firstWhere('id_utente', $utente->id);
            return [
                'utente' => $utente,
                'paziente' => $paziente
            ];
        });
    
        return view('medico/lista_pazienti', [
            'pazienti' => $pazienti
        ]);
    }
    

    public function showRegistraPaziente() : View {
        $disturbo = Disturbo::all();

        return view('medico/registra_paziente')->with('disturbo', $disturbo);
    }

    public function storeUser(Request $request): RedirectResponse {
        $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'cognome' => ['required', 'string', 'max:255'],
            'data_di_nascita' => ['required', 'date', 'before:' . Carbon::now()->subYears(1)->format('d-m-Y')],    //cambia
            'genere' => ['required', 'string', 'max:255'],
            'indirizzo' => ['required', 'string', 'max:255'],
            'telefono' => ['required', 'max:10', 'unique:utenti'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:utenti'],
            'disturbi' => ['required', 'array'], // Validato come array
            'disturbi.*' => ['string', 'max:255'], // Ogni elemento dell'array deve essere una stringa
            'username' => ['required', 'string', 'min:4', 'max:255', 'unique:utenti'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'nome' => $request->nome,
            'cognome' => $request->cognome,
            'data_di_nascita' => $request->data_di_nascita,
            'genere' => $request->genere,
            'indirizzo' => $request->indirizzo,
            'telefono' => $request->telefono,
            'email' => $request->email,
            'ruolo' => "paziente",
            'username' => $request->username,
            'password' => Hash::make($request->password),
        ]);

        $paz = Paziente::create([
            'id_utente' => $user->id,
        ]);

        foreach ($request->disturbi as $disturbo) {
            Disturbo_paziente::create([
                'id_paziente' => $paz->id,
                'id_disturbo' => $disturbo,
            ]);
        }

        // Ottieni l'ID del medico autenticato
        $medicoId = Auth::user()->medico->id ?? null;

        if ($medicoId) {
            Pazienti_medici::create([
                'id_paziente' => $paz->id,
                'id_medico' => $medicoId, // Utilizza l'ID del medico autenticato
            ]);
        }

        event(new Registered($user));

        return redirect()->route('med');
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

        return redirect()->route('med');
    }

    public function showModificaPassword(): View {
        return view('medico/modifica_password_medico');
    }
    
    public function visualizzaCartellaClinica($id): View {
        
        $paziente = User::where('id', $id)->first();
        $a = Paziente::where('id_utente', $id)->pluck('id')->first();
        $dis = Disturbo_paziente::where('id_paziente', $a)->pluck('id_disturbo');
        $disturbi = Disturbo::whereIn('id', $dis)->get();
        $terapia = Terapia::where('id_paziente', $a)->first();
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
    
    
    
    public function addTerapia($id): View {
        $paziente = User::where('id', $id)->first();
        return view('terapia.inserisci_terapia', ['paziente' => $paziente]);
    }
    
    public function storeTerapia(newTerapyRequest $request, User $id): RedirectResponse {

        
        $idPaz = $id->id;
        $pat = Paziente::where('id_utente', $idPaz)->first();
        
        $pazi = User::where('id', $idPaz)->pluck('id')->first();
        
        
        $request->validated();
        Terapia::create([
            'id_paziente' => $pat->id,
            'nome' => $request->nome,
            'descrizione' => $request->descrizione,
            'modifiche' => 0,
            'visto' => true,
        ]);
        
        
        //return view('public');
        return redirect()->route('visualizza_CC', ['id' => $pazi]);
        
    }
    

    //inizio modifica terapia
    public function modificaTerapia($idTerapia): View {
        
        $idP = Terapia::where('id', $idTerapia )->pluck('id_paziente')->first();
        $pazi = Paziente::where('id', $idP)->pluck('id_utente')->first();
        $paziente = User::where('id', $pazi)->first();
        $terapia = Terapia::where('id', $idTerapia)->first();
        
    
        return view('terapia.modifica_terapia', ['terapia' => $terapia, 'paziente' => $paziente]);    
       
    }

    public function updateTerapia(newTerapyRequest $request,  $idT,  $idP): RedirectResponse {
        
        $terapia = Terapia::findOrFail($idT);
        $terapia->fill($request->validated());
        $terapia->increment('modifiche');
        $terapia->update([
            'visto' => false,
        ]);
        $terapia->save();
        $id = User::where('id', $idP)->pluck('id')->first();
        return redirect()->route('visualizza_CC', ['id' => $id]);
    }
    //fine
    
    public function showAggiungiDisturbo($id): View {
        $id_paziente = Paziente::where('id_utente', $id)->value('id');
        $b = Disturbo_paziente::where('id_paziente', $id_paziente)->pluck('id_disturbo');
        $disturbi = Disturbo::whereNotIn('id', $b)->get();
    
        return view('medico/aggiungi_disturbo_medico', [
            'disturbo' => $disturbi, 
            'id_paziente' => $id_paziente,
            'id_utente' => $id,
        ]);
    }
    
    public function aggiungiDisturbo($id, Request $request): RedirectResponse {
        $request->validate([
            'disturbi' => ['required', 'array'], 
            'disturbi.*' => ['integer', 'exists:disturbi,id'], 
        ]);

        $id_paziente = Paziente::where('id_utente', $id)->value('id');
    
        foreach ($request->disturbi as $disturbo_id) {
            Disturbo_paziente::create([
                'id_paziente' => $id_paziente,
                'id_disturbo' => $disturbo_id,
            ]);
        }
    
        return redirect()->route('visualizza_CC', ['id' => $id]);
    }
    
    public function filtraDisturbi(Request $request, $idP)
    {   
        $idPaz = Paziente::where('id_utente', $idP)->pluck('id')->first();
        $Dis = Disturbo_paziente::where('id_paziente', $idPaz)->pluck('id');
        $query = Episodi::whereIn('id_disturbo', $Dis);

        if ($request->has('tipo_disturbo') && !empty($request->tipo_disturbo)) {
            $a = Disturbo_paziente::where('id_disturbo', $request->tipo_disturbo)->where('id_paziente', $idPaz)->pluck('id');
            $query->whereIn('id_disturbo', $a);
        }

        if ($request->has('intensita_min') && !empty($request->intensita_min)) {
            $query->where('intensità', '>=', $request->intensita_min);
        }

        if ($request->has('intensita_max') && !empty($request->intensita_max)) {
            $query->where('intensità', '<=', $request->intensita_max);
        }

        $episodi = $query->get();
        $b = Disturbo_paziente::where('id_paziente', $idPaz)->pluck('id_disturbo');
        $disturbi = Disturbo::whereIn('id', $b)->get(); 
        $paziente = User::find($idP); 
        $terapia = Terapia::where('id_paziente', $idPaz)->first();
        foreach($episodi as $episodio){
             $nome = Disturbo_paziente::where('id', $episodio->id_disturbo)->pluck('id_disturbo');
             $nomeDis = Disturbo::where('id', $nome)->pluck('nome')->first();
             $episodio->nome = $nomeDis;
            
        }

        $paziente->idP = $idPaz;
        return view('cartella_clinica', compact('episodi', 'disturbi', 'paziente', 'terapia'));
    }
    

    
}
