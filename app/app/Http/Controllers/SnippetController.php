<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class SnippetController extends Controller
{
    public function snippet(Request $request): Response
    {
        $ricerca = $request->query('ricerca', '');

        $query = DB::table('Studente');

        if (!empty($ricerca)) {
            $query->where(function ($q) use ($ricerca) {
                $q->where('matricola', 'LIKE', '%' . $ricerca . '%')
                  ->orWhere('nome', 'LIKE', '%' . $ricerca . '%')
                  ->orWhere('cognome', 'LIKE', '%' . $ricerca . '%');
            });
        }

        $studenti = $query->orderBy('matricola')->get();

        $html = '';

        foreach ($studenti as $studente) {
            $html .= "
                <tr>
                    <td>{$studente->matricola}</td>
                    <td>{$studente->nome}</td>
                    <td>{$studente->cognome}</td>
                    <td>{$studente->data_nascita}</td>
                    <td>
                        <div class='action-links'>
                            <a href='/studente/{$studente->matricola}' class='action-link view'>Vai ai dati</a>
                            <a href='/modifica_studente/{$studente->matricola}' class='action-link edit'>Modifica</a>
                        </div>
                    </td>
                </tr>
            ";
        }

        return response($html)
            ->header('Content-Type', 'text/html');
    }

    public function snippetJson(Request $request)
    {
        $ricerca = $request->query('ricerca', '');

        $query = DB::table('Studente');

        if (!empty($ricerca)) {
            $query->where(function ($q) use ($ricerca) {
                $q->where('matricola', 'LIKE', '%' . $ricerca . '%')
                  ->orWhere('nome', 'LIKE', '%' . $ricerca . '%')
                  ->orWhere('cognome', 'LIKE', '%' . $ricerca . '%');
            });
        }

        // Sorting - allow only specific columns to avoid SQL injection
        $allowedSorts = ['matricola', 'nome', 'cognome', 'data_nascita'];
        $sort = $request->query('sort', 'matricola');
        $dir = strtolower($request->query('dir', 'asc')) === 'desc' ? 'desc' : 'asc';
        if (!in_array($sort, $allowedSorts)) {
            $sort = 'matricola';
        }

        $studenti = $query->orderBy($sort, $dir)->paginate(10);

        $items = $studenti->items();
        $links = (string) $studenti->links('vendor.pagination.custom');

        return response()->json([
            'ricerca' => $ricerca,
            'count' => $studenti->total(),
            'data' => $items,
            'links' => $links,
        ]);
    }

    public function getStudente($matricola)
    {
        $studente = DB::table('Studente')->where('matricola', $matricola)->first();

        if (!$studente) {
            return response()->json(['message' => 'Studente non trovato'], 404);
        }

        return response()->json($studente);
    }

    public function createStudenteJson(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'cognome' => 'required|string|max:255',
            'data_nascita' => 'required|date',
        ]);

        try {
            DB::table('Studente')->insert([
                'nome' => $validated['nome'],
                'cognome' => $validated['cognome'],
                'data_nascita' => $validated['data_nascita'],
            ]);

            // try to retrieve the newly created record (best-effort)
            $new = DB::table('Studente')
                ->where('nome', $validated['nome'])
                ->where('cognome', $validated['cognome'])
                ->where('data_nascita', $validated['data_nascita'])
                ->orderBy('matricola', 'desc')
                ->first();

            return response()->json(['message' => 'Created', 'data' => $new], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Errore durante la creazione', 'error' => $e->getMessage()], 500);
        }
    }

    public function updateStudenteJson(Request $request, $matricola)
    {
        $studente = DB::table('Studente')->where('matricola', $matricola)->first();

        if (!$studente) {
            return response()->json(['message' => 'Studente non trovato'], 404);
        }

        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'cognome' => 'required|string|max:255',
            'data_nascita' => 'required|date',
        ]);

        try {
            DB::table('Studente')
                ->where('matricola', $matricola)
                ->update([
                    'nome' => $validated['nome'],
                    'cognome' => $validated['cognome'],
                    'data_nascita' => $validated['data_nascita'],
                ]);

            $updated = DB::table('Studente')->where('matricola', $matricola)->first();

            return response()->json(['message' => 'OK', 'data' => $updated]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Errore durante l\'aggiornamento', 'error' => $e->getMessage()], 500);
        }
    }

    public function deleteStudenteJson($matricola)
    {
        $studente = DB::table('Studente')->where('matricola', $matricola)->first();

        if (!$studente) {
            return response()->json(['message' => 'Studente non trovato'], 404);
        }

        try {
            DB::table('Studente')->where('matricola', $matricola)->delete();
            return response()->json(['message' => 'Deleted']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Errore durante la cancellazione', 'error' => $e->getMessage()], 500);
        }
    }

    public function professoriSnippetJson(Request $request)
    {
        $ricerca = $request->query('ricerca', '');

        $query = DB::table('Professore');

        if (!empty($ricerca)) {
            $query->where(function ($q) use ($ricerca) {
                $q->where('matricola', 'LIKE', '%' . $ricerca . '%')
                  ->orWhere('nome', 'LIKE', '%' . $ricerca . '%')
                  ->orWhere('cognome', 'LIKE', '%' . $ricerca . '%')
                  ->orWhere('materia', 'LIKE', '%' . $ricerca . '%');
            });
        }

        $allowedSorts = ['matricola', 'nome', 'cognome', 'materia', 'data_nascita'];
        $sort = $request->query('sort', 'matricola');
        $dir = strtolower($request->query('dir', 'asc')) === 'desc' ? 'desc' : 'asc';
        if (!in_array($sort, $allowedSorts)) {
            $sort = 'matricola';
        }

        $professori = $query->orderBy($sort, $dir)->paginate(10);

        return response()->json([
            'ricerca' => $ricerca,
            'count' => $professori->total(),
            'data' => $professori->items(),
            'links' => (string) $professori->links('vendor.pagination.custom'),
        ]);
    }

    public function getProfessore($matricola)
    {
        $professore = DB::table('Professore')->where('matricola', $matricola)->first();

        if (!$professore) {
            return response()->json(['message' => 'Professore non trovato'], 404);
        }

        return response()->json($professore);
    }

    public function createProfessoreJson(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'cognome' => 'required|string|max:255',
            'materia' => 'required|string|max:255',
            'data_nascita' => 'required|date',
        ]);

        try {
            DB::table('Professore')->insert($validated);

            $new = DB::table('Professore')
                ->where('nome', $validated['nome'])
                ->where('cognome', $validated['cognome'])
                ->where('materia', $validated['materia'])
                ->where('data_nascita', $validated['data_nascita'])
                ->orderBy('matricola', 'desc')
                ->first();

            return response()->json(['message' => 'Created', 'data' => $new], 201);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Errore durante la creazione', 'error' => $e->getMessage()], 500);
        }
    }

    public function updateProfessoreJson(Request $request, $matricola)
    {
        $professore = DB::table('Professore')->where('matricola', $matricola)->first();

        if (!$professore) {
            return response()->json(['message' => 'Professore non trovato'], 404);
        }

        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'cognome' => 'required|string|max:255',
            'materia' => 'required|string|max:255',
            'data_nascita' => 'required|date',
        ]);

        try {
            DB::table('Professore')->where('matricola', $matricola)->update($validated);

            $updated = DB::table('Professore')->where('matricola', $matricola)->first();

            return response()->json(['message' => 'OK', 'data' => $updated]);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Errore durante l\'aggiornamento', 'error' => $e->getMessage()], 500);
        }
    }

    public function deleteProfessoreJson($matricola)
    {
        $professore = DB::table('Professore')->where('matricola', $matricola)->first();

        if (!$professore) {
            return response()->json(['message' => 'Professore non trovato'], 404);
        }

        try {
            DB::table('Professore')->where('matricola', $matricola)->delete();
            return response()->json(['message' => 'Deleted']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Errore durante la cancellazione', 'error' => $e->getMessage()], 500);
        }
    }
}
