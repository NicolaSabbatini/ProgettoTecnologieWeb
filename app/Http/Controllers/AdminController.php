<?php

namespace App\Http\Controllers;


use App\Models\User;
use App\Http\Requests\newFaqRequest;
use App\Models\Disturbo;
use App\Models\Resources\Faq;
use App\Models\Med;
use App\Models\Pazienti_medici;
use App\Models\Paziente;
use App\Models\Episodi;
use App\Models\Terapia;
use App\Models\Disturbo_paziente;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Carbon\Carbon;


class AdminController extends Controller
{
    protected $_faqModel;

    public function __construct() {
        $this->_faqModel = new Faq;
        $this->middleware('can:isAdmin');
    }

    public function index(): View {
        return view('amministratore/area_amministratore');
    }

    public function showFaqAmministratore() : View {
        $faq = $this->_faqModel->getFaq();

        return view('amministratore/faq_amministratore')->with('faq',$faq);
    }
      
    public function showFaqSingola($id) {
        $faq = Faq::findOrFail($id);

        return view('amministratore/faq_singola')->with('faq', $faq);
    }
    
    
    public function addFaq(): View {
        $faq = $this->_faqModel->getFaq();

        return view('amministratore/insertNuovaFaq')->with('faq', $faq);
    }

    public function modificaFaq($id): View {
        $faq = Faq::findOrFail($id);

        return view('amministratore/modifica_faq')->with('faq', $faq);
    }

    public function updateFaq(newFaqRequest $request, $id): RedirectResponse {
        $faq = Faq::findOrFail($id);
        $faq->fill($request->validated());
        $faq->save();
    
        return redirect()->action([AdminController::class, 'showFaqAmministratore']);
    }

    public function deleteFaq($id): RedirectResponse {
        $faq = Faq::findOrFail($id);
        $faq->delete();
    
        return redirect()->route('faq_amministratore')->with('success', 'FAQ eliminata con successo!');
    }

    public function storeFaq(newFaqRequest $request): RedirectResponse {
        $faq = new Faq;
        $faq->fill($request->validated());
        $faq->save();

        return redirect()->action([AdminController::class, 'showFaqAmministratore']);
    }

    public function showDisturbi() : View {
        $disturbo = Disturbo::all();

        return view('amministratore/gestisci_disturbi')->with('disturbo', $disturbo);
    }

    public function showAggiungiDisturbo(): View {
        return view('amministratore/aggiungi_disturbo');
    }

    public function addDisturbo(Request $request) {
        $request->validate([
            'nome' => ['required','string','max:255'],
            'descrizione' => ['required', 'string', 'max:2500'],
        ]);

        Disturbo::create($request->all());

        return redirect()->route('gestisci_disturbi');
    }

    public function modificaDisturbo(Request $request, $id) {
        $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'descrizione' => ['required', 'string', 'max:2500'],
        ]);

        $disturbo = Disturbo::findOrFail($id);

        $disturbo->update([
            'nome' => $request->input('nome'),
            'descrizione' => $request->input('descrizione'),
        ]);

        return redirect()->route('gestisci_disturbi');
    }

    public function showModificaDisturbo($id): View {
        $disturbo = Disturbo::findOrFail($id);

        return view('amministratore/modifica_disturbo', compact('disturbo'));
    }

    public function deleteDisturbo($id): RedirectResponse {
        $disturbo = Disturbo::findOrFail($id);
        $disturbo->delete();
    
        return redirect()->route('gestisci_disturbi')->with('success', 'Disturbo eliminato con successo!');
    }
    
     public function visualizzaClinici(): View {
        
        $medici = User::where('ruolo', 'medico')->orderBy('cognome', 'asc')->get();
        $idMedici = $medici->pluck('id');

        $mediciInfo = Med::whereIn('id_utente', $idMedici)->get();

        foreach ($medici as $medico) {
            $info = $mediciInfo->firstWhere('id_utente', $medico->id);
			$medico->idM = $info->id ?? null;
            $medico->role = $info->ruolo ?? null;
            $medico->specializzazione = $info->specializzazione ?? null;
        }
        return view('amministratore/lista_clinici', ['medici' => $medici]);
    }
    
    public function visualizzaPazienti($id): View {
        
        $idMed = Med::where('id_utente', $id)->pluck('id')->first();
        $idPazMed = Pazienti_medici::where('id_medico', $idMed)->pluck('id_paziente');
        $medico = User::where('id', $id)->first();
      
        
        $idPaz = Paziente::whereIn('id', $idPazMed)->get();
        $d = $idPaz->pluck('id_utente');
        $e = User::whereIn('id', $d)->get();
    
        // Mappare i pazienti con gli ID paziente in un unico array associativo
        $pazienti = $e->map(function ($utente) use ($idPaz) {
            $paziente = $idPaz->firstWhere('id_utente', $utente->id);
            return [
                'utente' => $utente,
                'paziente' => $paziente
            ];
        });
    
        return view('medico/lista_pazienti', [
            'pazienti' => $pazienti,
            'medico' => $medico
        ]);
    }
    
    
    
    public function registraMedico(): View
    {
        return view('amministratore/registra_nuovo_medico');
    }
 
    public function storeMedico(Request $request): RedirectResponse
    {
        $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'cognome' => ['required', 'string', 'max:255'],
            'data_di_nascita' => ['required', 'date'],
            'genere' => ['required', 'max:255'],
            'indirizzo' => ['required', 'max:255'],
            'telefono' => ['required', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'ruolo' => ['required', 'string', 'max:255'],
            'specializzazione' => ['required', 'string', 'max:255'],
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
            'ruolo' => "medico",    //la registrazione la può fare solo un medico
            'username' => $request->username,
            'password' => Hash::make($request->password),
        ]);

        Med::create([
            'id_utente' => $user->id,
            'ruolo' => $request->ruolo,
            'specializzazione' => $request->specializzazione,
        ]);

        event(new Registered($user));

        return redirect()->route('lista_clinici');
    }
    
    
    public function modificaMedico($id): View {
        $medico = User::findOrFail($id);
        return view('amministratore/modifica_medico', ['medico' => $medico]);
    }

    public function updateMedico(Request $request, $id): RedirectResponse {
        
        /*
        $medico = User::findOrFail($id);
        $doc = Med::where('id_utente', $id)->pluck('id')->first();
        $doctor = Med::findOrFail($doc);
        $request->validate();
        $medico->fill([
            'nome' => $request->nome,
            'cognome' => $request->cognome,
            'data_di_nascita' => $request->data_di_nascita,
            'genere' => $request->genere,
            'indirizzo' => $request->indirizzo,
            'telefono' => $request->telefono,
            'email' => $request->email,
            'username' => $request->username,
            'password' => Hash::make($request->password),
        ]); 
        $medico->save();
    
        
        $doctor->fill([
            'ruolo' => $request->ruolo,
            'specializzazione' => $request->specializzazione,
        ]);
        $doctor->save();
        */
        $medico = User::findOrFail($id);
        
        
        
         $validatedData = $request->validate([
            'nome' => ['required', 'string', 'max:16'],
            'cognome' => ['required', 'string', 'max:16'],
            'data_di_nascita' => ['required', 'date', 'before:' . Carbon::now()->subYears(18)->format('d-m-Y')],
            'genere' => ['required', 'max:255'],
            'indirizzo' => ['required', 'max:255'],
            'telefono' => ['required', 'string', 'max:10', 'unique:utenti,telefono,' . $medico->id],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:utenti,email,' . $medico->id],
            'ruolo' => ['required', 'string', 'max:255'],
            'specializzazione' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'min:4', 'max:16', 'unique:utenti,username,' . $medico->id],
        ]);
        
        $medico->update([
            'nome' => $request->nome,
            'cognome' => $request->cognome,
            'data_di_nascita' => $request->data_di_nascita,
            'genere' => $request->genere,
            'indirizzo' => $request->indirizzo,
            'telefono' => $request->telefono,
            'email' => $request->email,
            'username' => $request->username,
        ]); 
        $medico->save();
        
        
        $doc = Med::where('id_utente', $id)->pluck('id')->first();
        $doctor = Med::findOrFail($doc);
        
        $doctor->update([
            'ruolo' => $request->input('ruolo'),
            'specializzazione' => $request->input('specializzazione'),
        ]);
        $doctor->save();
        
        
        
        
        return redirect()->action([AdminController::class, 'visualizzaClinici']);
    }
    //fine

    public function deleteMedico($id): RedirectResponse {
        $medico = User::findOrFail($id);
        $idM = $medico->id;
        $idMed = Med::where('id_utente', $idM)->pluck('id');
        $idpaz = Pazienti_medici::whereIn('id_medico', $idMed)->pluck('id');
        $idUsers = Paziente::whereIn('id', $idpaz)->pluck('id_utente');
        $medico->delete();
        foreach($idUsers as $idP){
            $paziente = User::findOrFail($idP);
            $paziente->delete();
        }
    
        return redirect()->action([AdminController::class, 'visualizzaClinici'])->with('success', 'FAQ eliminata con successo!');
    }
    
    public function visualizzaDirettoPazienti(): View {
        
        //$adminId = Auth::user()->amministratori->id;
        //$idPazMed = Pazienti_medici::where('id_medico', $medicoId)->pluck('id_paziente');
        $e = User::where('ruolo','=','paziente')->orderBy('nome', 'asc')->get();
        //$pazienti = User::whereIn('id', $idPaz)->orderBy('cognome', 'asc')->get();
        
       
        $idPaz = Paziente::get();
        $pazienti = $e->map(function ($utente) use ($idPaz) {
            $paziente = $idPaz->firstWhere('id_utente', $utente->id);
            return [
                'utente' => $utente,
                'paziente' => $paziente
            ];
        });
    
        return view('amministratore/visualizza_pazienti_admin', ['pazienti' => $pazienti]);
    }
    
    public function eliminaPaziente($id): RedirectResponse {
        $paziente = User::findOrFail($id);
        $paziente->delete();
    
        return redirect()->route('visualizza_pazienti_admin');
        
    }
    
   public function analisiDati(): View {
        // media pazienti
        $cl = Med::count();
        $pz = Paziente::count();
		if($cl){
        $mediaPaz = $pz / $cl;
        }else{
            $mediaPaz = 0;
        }
        
        

        // conta disturbi
        $conta = array();
        $nomi = array();
        $disturbi = Disturbo::pluck('nome')->unique();

        foreach ($disturbi as $disturbo) {
            $dis = Disturbo::where('nome', $disturbo)->pluck('id');
            $nomi[] = $disturbo;
            $u = 0;

            foreach ($dis as $id) {
                $episodi = Episodi::where('id_disturbo', $id)->count();
                $u += $episodi;
            }

            $conta[] = $u;
        }

        // pazienti
        $pazienti = User::where('ruolo', 'paziente')->orderBy('cognome', 'asc')->get();


        foreach ($pazienti as $paziente) {
            $info = Paziente::where('id_utente', $paziente->id)->pluck('id')->first();
            $d = Disturbo_paziente::where('id_paziente', $info)->count();
            $pp = Disturbo_paziente::where('id_paziente', $info)->pluck('id');
            $episodio = Episodi::whereIn('id_disturbo', $pp)->count();
            if($d){    
                $mediaEp = $episodio/$d;}
            else{
                $mediaEp = 0;}
            $modifiche = Terapia::where('id_paziente', $info)->pluck('modifiche')->first();
            $paziente->id = $info;
            $paziente->modifiche = $modifiche ?? null;
            $paziente->mediaEp = $mediaEp;
        }

        return view('amministratore/analisi_dati', [
            'mediaPazienti' => $mediaPaz,
            'conta' => $conta,
            'nomeDisturbo' => $nomi,
            'pazienti' => $pazienti
        ]);
    }

}

