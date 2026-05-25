<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfessoriController extends Controller
{
    public function mostraProfessore($id)
    {
        $professore = \Illuminate\Support\Facades\DB::table('Professore')
            ->where('matricola', $id)
            ->first();

        $dati = $professore ? [
            'matricola' => $professore->matricola,
            'nome' => $professore->nome,
            'cognome' => $professore->cognome,
            'data_nascita' => $professore->data_nascita,
            'materia' => $professore->materia ?? null,
        ] : [
            'matricola' => $id,
            'nome' => null,
            'cognome' => null,
            'data_nascita' => null,
            'materia' => null,
        ];

        return view('dati_professore', $dati);
    }

    public function mostraProfessori(Request $request)
    {
        $ricerca = $request->input('ricerca', '');

        $query = \Illuminate\Support\Facades\DB::table('Professore');

        if (!empty($ricerca)) {
            $query->where(function ($q) use ($ricerca) {
                $q->where('matricola', 'LIKE', '%' . $ricerca . '%')
                  ->orWhere('nome', 'LIKE', '%' . $ricerca . '%')
                  ->orWhere('cognome', 'LIKE', '%' . $ricerca . '%')
                  ->orWhere('materia', 'LIKE', '%' . $ricerca . '%');
            });
        }

        $professori = $query->orderBy('matricola')->paginate(10)->appends(['ricerca' => $ricerca]);

        return view('professori', [
            'professori' => $professori,
            'ricerca' => $ricerca,
        ]);
    }
}
