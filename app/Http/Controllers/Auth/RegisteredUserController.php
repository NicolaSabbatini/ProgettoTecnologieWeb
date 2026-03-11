<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Med;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Carbon\Carbon;
use Illuminate\Validation\Rules\Unique;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nome' => ['required', 'string', 'max:16'],
            'cognome' => ['required', 'string', 'max:16'],
            'data_di_nascita' => ['required', 'date', 'before:' . Carbon::now()->subYears(18)->format('d-m-Y')],
            'genere' => ['required', 'max:255'],
            'indirizzo' => ['required', 'max:255'],
            'telefono' => ['required', 'max:10', 'unique:utenti'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:utenti'],
            'ruolo' => ['required', 'string', 'max:255'],
            'specializzazione' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'min:4', 'max:16', 'unique:utenti'],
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

        Auth::login($user);

        return redirect()->route('med');
    }
}
