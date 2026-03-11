<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\MedController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FiltroController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

/*
|----------------------
|ROTTE PUBBLICHE
|----------------------
*/

Route::get('/', [PublicController::class, 'showPubblica'])
    ->name('public');

Route::get('/chi_siamo', [PublicController::class, 'showChi'])
    ->name('chi');

Route::get('/dove_siamo', [PublicController::class, 'showDove'])
    ->name('dove');

Route::get('/medici', [PublicController::class, 'showMedici'])
    ->name('medici');

Route::get('/faq', [PublicController::class, 'showFaq'])
    ->name('faq');

/*
|----------------------
|ROTTE PAZIENTE
|----------------------
*/

//HOME
Route::get('/area_paziente', [UserController::class, 'index'])
    ->name('user');

//MODIFICA DATI
Route::get('/modifica_dati', [UserController::class, 'showModificaDati'])
    ->name('modifica_dati');

Route::get('/modifica_dati_paziente', [UserController::class, 'showModificaDatiAnagrafici'])
    ->name('modifica_dati_paziente');

Route::post('/modifica_dati_paziente', [UserController::class, 'modificaDatiAnagrafici'])
    ->name('modifica_dati_paziente');

Route::get('/modifica_password_paziente', [UserController::class, 'showModificaPassword'])
    ->name('modifica_password_paziente');

Route::post('/modifica_password_paziente', [UserController::class, 'modificaPassword'])
    ->name('modifica_password_paziente');

//CARTELLA CLINICA
Route::get('/visualizza_CC', [UserController::class, 'visualizzaCartellaClinica'])
    ->name('visualizza_CC_Paziente');

Route::get('/lista_episodi', [UserController::class, 'listaEpisodi'])
    ->name('lista_episodi');

Route::delete('/episodio{id}', [UserController::class, 'deleteEpisodio'])
    ->name('elimina_episodio');

Route::get('aggiungi_episodio', [UserController::class, 'addEpisodio'])
    ->name('aggiungi_episodio');

Route::post('conferma_episodio', [UserController::class, 'confermaEpisodio'])
    ->name('conferma_episodio');
Route::get('conferma_episodio.store', [UserController::class, 'showConfermaEpisodio'])
    ->name('getConferma');

Route::post('aggiungi_episodio_store', [UserController::class, 'storeEpisodio'])
    ->name('aggiungi_episodio.store');






/*  
|----------------------
|ROTTE MEDICO
|----------------------
*/

//HOME
Route::get('/area_medico', [MedController::class, 'index'])
    ->name('med');

//MODIFICA PASSWORD
Route::get('/modifica_password_medico', [MedController::class, 'showModificaPassword'])
    ->name('modifica_password_medico');

Route::post('/modifica_password_medico', [MedController::class, 'modificaPassword'])
    ->name('modifica_password_medico');

//REGISTRA PAZIENTE
Route::post('/registra_paziente', [MedController::class, 'storeUser'])
    ->name('registra_paziente');

Route::get('/registra_paziente', [MedController::class, 'showRegistraPaziente'])
    ->name('registra_paziente');

//CARTELLA CLINICA
Route::get('/visualizza_CC/{id}', [MedController::class, 'visualizzaCartellaClinica'])
    ->name('visualizza_CC');
Route::get('/filtra_disturbi/{idP}', [MedController::class, 'filtraDisturbi'])
    ->name('filtra_disturbi');
Route::get('/aggiungi_disturbo_medico/{id}', [MedController::class, 'showAggiungiDisturbo'])
    ->name('aggiungi_disturbo_medico');

Route::post('/aggiungi_disturbo_medico/{id}', [MedController::class, 'aggiungiDisturbo'])
    ->name('aggiungi_disturbo_medico');

//I TUOI PAZIENTI
Route::get('/lista_pazienti', [MedController::class, 'showListaPazienti'])
    ->name('lista_pazienti');


//CRUD TERAPIE
Route::get('/aggiungi_terapia/{id}', [MedController::class, 'addTerapia'])
    ->name('aggiungi_terapia');
Route::post('/registra_nuova_terapia/{id}', [MedController::class, 'storeTerapia'])
    ->name('aggiungi_terapia.store');

Route::get('/modifica_terapia/{idTerapia}', [MedController::class, 'modificaTerapia'])
    ->name('modifica_terapia');
Route::post('/update_terapia/{idT}/{idP}', [MedController::class, 'updateTerapia'])
    ->name('update_terapia');



/*
|----------------------
|ROTTE AMMINISTRATORE
|----------------------
*/

//HOME
Route::get('/area_amministratore', [AdminController::class, 'index'])
    ->name('admin');

//DISTURBI
Route::get('/gestisci_disturbi', [AdminController::class, 'showDisturbi'])
    ->name('gestisci_disturbi');

Route::get('/aggiungi_disturbo', [AdminController::class, 'showAggiungiDisturbo'])
    ->name('aggiungi_disturbo');

Route::post('/aggiungi_disturbo', [AdminController::class, 'addDisturbo'])
    ->name('aggiungi_disturbo');

Route::get('/modifica_disturbo/{id}', [AdminController::class, 'showModificaDisturbo'])
    ->name('modifica_disturbo');

Route::match(['put', 'post'], '/modifica_disturbo/{id}', [AdminController::class, 'modificaDisturbo'])
    ->name('modifica_disturbo');

Route::delete('/disturbo/{id}', [AdminController::class, 'deleteDisturbo'])
    ->name('elimina_disturbo');

//FAQ
Route::get('/faq_amministratore', [AdminController::class, 'showFaqAmministratore'])
    ->name('faq_amministratore');

Route::get('/faq_singola', [AdminController::class, 'showFaqSingola'])
    ->name('faq_singola');

Route::get('/inserisci_faq', [AdminController::class, 'addFaq'])
    ->name('newfaq');

Route::post('/nuova_faq', [AdminController::class, 'storeFaq'])
    ->name('newfaq.store');

Route::get('/faq_singola/{id}', [AdminController::class, 'showFaqSingola'])
    ->name('faq_singola');

Route::get('/modifica_faq/{id}', [AdminController::class, 'modificaFaq'])
    ->name('modifica_faq');

Route::match(['put', 'post'], '/modifica_faq/{id}', [AdminController::class, 'updateFaq'])
    ->name('modifica_faq');

Route::delete('/faq/{id}', [AdminController::class, 'deleteFaq'])
    ->name('elimina_faq');

Route::get('/lista_clinici', [AdminController::class, 'visualizzaClinici'])
    ->name('lista_clinici');

Route::get('/visualizza_pazienti1/{id}', [AdminController::class, 'visualizzaPazienti'])
    ->name('visualizza_pazienti.admin');


Route::get('/registra_medico', [AdminController::class, 'registraMedico'])
    ->name('registra_medico.admin');
Route::post('/aggiungi_medico', [AdminController::class, 'storeMedico'])
    ->name('store_medico.admin');

Route::get('/modifica_medico/{id}', [AdminController::class, 'modificaMedico'])
    ->name('modifica_medico.admin');
Route::match(['put','post'],'/update_medico/{id}', [AdminController::class, 'updateMedico'])
    ->name('update_medico');

Route::delete('elimina_medico/{id}', [AdminController::class, 'deleteMedico'])
    ->name('elimina_medico.admin');

Route::get('/visualizza_pazienti_admin', [AdminController::class, 'visualizzaDirettoPazienti'])
    ->name('visualizza_pazienti_admin');

Route::get('/eliminaPaziente/{id}', [AdminController::class, 'eliminaPaziente'])
    ->name('eliminaPaziente');

Route::get('/analisiDati', [AdminController::class, 'analisiDati'])
    ->name('analisiDati');
require __DIR__.'/auth.php';








