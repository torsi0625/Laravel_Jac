<?php

use Illuminate\Support\Facades\Route;

// Importa il controller all'inizio del file
use App\Http\Controllers\SalutoController;
use App\Http\Controllers\StudentiController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\StudentiFormController;
use App\Http\Controllers\SnippetController;
use App\Http\Controllers\ProfessoriController;

Route::get('/', function () {
    return view('ciao_statico');
});

Route::get('/welcome', function () {
    return view('welcome');
});

Route::get('/saluto/{nome}', function ($nome) {
    return view('ciao_dinamico',
     ['utente' => $nome,
     'data'=>date("d-m-Y "),
     'ora'=>date("H:i:s"),
     'giorni_settimana'=>['lun','mar','mer','gio','ven','sab','dom']]
     );
});

Route::get('/saluto1/{nome}', [SalutoController::class, 'mostraSaluto']);

Route::get('/studenti', [StudentiController::class, 'mostraStudenti']);

Route::get('/studente/{id}', [StudentiController::class, 'mostraStudente']);

Route::get('/professori', [ProfessoriController::class, 'mostraProfessori']);

Route::get('/professore/{id}', [ProfessoriController::class, 'mostraProfessore']);

Route::get('/test_form', [FormController::class, 'showForm']);
Route::post('/test_form', [FormController::class, 'submitForm']);

Route::get('/form_studenti', [StudentiFormController::class, 'showForm']);
Route::post('/form_studenti', [StudentiFormController::class, 'storeStudente']);

Route::get('/modifica_studente/{matricola}', [StudentiFormController::class, 'editStudente']);
Route::put('/modifica_studente/{matricola}', [StudentiFormController::class, 'updateStudente']);

Route::get('/api/snippet', [SnippetController::class, 'snippet']);
Route::get('/api/snippetJson', [SnippetController::class, 'snippetJson']);
Route::get('/api/studente/{matricola}', [SnippetController::class, 'getStudente']);
Route::put('/api/studente/{matricola}', [SnippetController::class, 'updateStudenteJson']);
Route::post('/api/studente', [SnippetController::class, 'createStudenteJson']);
Route::delete('/api/studente/{matricola}', [SnippetController::class, 'deleteStudenteJson']);
Route::get('/api/professoriSnippetJson', [SnippetController::class, 'professoriSnippetJson']);
Route::get('/api/professore/{matricola}', [SnippetController::class, 'getProfessore']);
Route::put('/api/professore/{matricola}', [SnippetController::class, 'updateProfessoreJson']);
Route::post('/api/professore', [SnippetController::class, 'createProfessoreJson']);
Route::delete('/api/professore/{matricola}', [SnippetController::class, 'deleteProfessoreJson']);
