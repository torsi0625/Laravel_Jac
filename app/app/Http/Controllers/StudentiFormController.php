<?php

namespace App\Http\Controllers;

use App\Models\Studente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentiFormController extends Controller
{
    /**
     * Mostra il form per creare un nuovo studente
     */
    public function showForm()
    {
        return view('form_studenti');
    }

    /**
     * Salva il nuovo studente nel database
     */
    public function storeStudente(Request $request)
    {
        // Validazione dei dati
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'cognome' => 'required|string|max:255',
            'data_nascita' => 'required|date',
        ], [
            'nome.required' => 'Il nome è obbligatorio',
            'nome.string' => 'Il nome deve essere un testo',
            'nome.max' => 'Il nome non può superare 255 caratteri',
            'cognome.required' => 'Il cognome è obbligatorio',
            'cognome.string' => 'Il cognome deve essere un testo',
            'cognome.max' => 'Il cognome non può superare 255 caratteri',
            'data_nascita.required' => 'La data di nascita è obbligatoria',
            'data_nascita.date' => 'La data di nascita deve essere una data valida',
        ]);

        try {
            // Inserisci il nuovo studente
            DB::table('Studente')->insert([
                'nome' => $validated['nome'],
                'cognome' => $validated['cognome'],
                'data_nascita' => $validated['data_nascita'],
            ]);

            return redirect('/studenti')->with('success', 'Studente aggiunto con successo!');
        } catch (\Exception $e) {
            return redirect('/form_studenti')->with('error', 'Errore nell\'inserimento dello studente: ' . $e->getMessage());
        }
    }

    /**
     * Mostra il form di modifica con i dati dello studente precompilati
     */
    public function editStudente($matricola)
    {
        $studente = DB::table('Studente')
            ->where('matricola', $matricola)
            ->first();

        if (!$studente) {
            return redirect('/studenti')->with('error', 'Studente non trovato');
        }

        return view('form_modifica_studente', [
            'studente' => $studente,
        ]);
    }

    /**
     * Aggiorna i dati dello studente nel database
     */
    public function updateStudente(Request $request, $matricola)
    {
        // Recupera i dati originali
        $studente = DB::table('Studente')
            ->where('matricola', $matricola)
            ->first();

        if (!$studente) {
            return redirect('/studenti')->with('error', 'Studente non trovato');
        }

        // Validazione dei dati
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'cognome' => 'required|string|max:255',
            'data_nascita' => 'required|date',
        ], [
            'nome.required' => 'Il nome è obbligatorio',
            'nome.string' => 'Il nome deve essere un testo',
            'nome.max' => 'Il nome non può superare 255 caratteri',
            'cognome.required' => 'Il cognome è obbligatorio',
            'cognome.string' => 'Il cognome deve essere un testo',
            'cognome.max' => 'Il cognome non può superare 255 caratteri',
            'data_nascita.required' => 'La data di nascita è obbligatoria',
            'data_nascita.date' => 'La data di nascita deve essere una data valida',
        ]);

        // Controlla se almeno un campo è stato modificato
        if ($validated['nome'] === $studente->nome &&
            $validated['cognome'] === $studente->cognome &&
            $validated['data_nascita'] === $studente->data_nascita) {
            return redirect("/modifica_studente/{$matricola}")
                ->withInput()
                ->with('error', 'Nessun dato è stato modificato. Effettuare almeno una modifica.');
        }

        try {
            // Aggiorna i dati dello studente
            DB::table('Studente')
                ->where('matricola', $matricola)
                ->update([
                    'nome' => $validated['nome'],
                    'cognome' => $validated['cognome'],
                    'data_nascita' => $validated['data_nascita'],
                ]);

            return redirect('/studenti')->with('success', 'Studente modificato con successo!');
        } catch (\Exception $e) {
            return redirect("/modifica_studente/{$matricola}")
                ->withInput()
                ->with('error', 'Errore nella modifica dello studente: ' . $e->getMessage());
        }
    }
}
