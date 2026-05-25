<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SalutoController extends Controller
{
    public function mostraSaluto($nome)
    {
        $dati = [
            'utente' => $nome,
            'data'   => date("d-m-Y"),
            'ora'    => date("H:i:s"),
            'giorni_settimana' => ['lun', 'mar', 'mer', 'gio', 'ven', 'sab', 'dom']
        ];

        return view('ciao_dinamico', $dati);
    }
}
