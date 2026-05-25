<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FormController extends Controller
{
    public function showForm()
    {
        return view('test_form');
    }

    public function submitForm(Request $request)
    {
        $request->validate([
            'input_text' => 'required|string',
        ]);

        return redirect('/test_form')->with('message', 'Hai inviato: ' . $request->input('input_text'));
    }
}
