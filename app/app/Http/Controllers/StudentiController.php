<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentiController extends Controller
{
    public function mostraStudente($id)
    {
        /*CARICHIAMO LE INFORMAZIONI DELLO STUDENTE FACENDO LA QUERY SUL DB E UTILIZZANDO
        COME CHIAVE PRIMARIA LA ID CHE MI VIENE PASSATO NELL'INDIRIZZO */

        $studente = \Illuminate\Support\Facades\DB::table('Studente')
            ->where('matricola', $id)
            ->first();

        $dati = $studente ? [
            'matricola' => $studente->matricola,
            'nome' => $studente->nome,
            'cognome' => $studente->cognome,
            'data_nascita' => $studente->data_nascita,
        ] : [
            'matricola' => $id,
            'nome' => null,
            'cognome' => null,
            'data_nascita' => null,
        ];

        return view('dati_studente', $dati);
    }

    public function mostraStudenti(Request $request)
    {
        $ricerca = $request->input('ricerca', '');

        $query = \Illuminate\Support\Facades\DB::table('Studente');

        if (!empty($ricerca)) {
            $query->where(function ($q) use ($ricerca) {
                $q->where('matricola', 'LIKE', '%' . $ricerca . '%')
                  ->orWhere('nome', 'LIKE', '%' . $ricerca . '%')
                  ->orWhere('cognome', 'LIKE', '%' . $ricerca . '%');
            });
        }

        $studenti = $query->orderBy('matricola')->paginate(10)->appends(['ricerca' => $ricerca]);

        return view('studenti', [
            'studenti' => $studenti,
            'ricerca' => $ricerca,
        ]);
    }
}
