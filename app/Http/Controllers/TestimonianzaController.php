<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class TestimonianzaController extends Controller
{
    public function invia(Request $request)
    {
        $request->validate([
            'nome' => 'required',
            'messaggio' => 'required',
            'consenso' => 'accepted',
        ]);

        $dati = $request->only('nome', 'messaggio');

        // Invia l'email alla tua casella personale
        Mail::raw("Nuova testimonianza da {$dati['nome']}:\n\n{$dati['messaggio']}", function ($message) {
            $message->to('mariataniaprete@icloud.com')
                    ->subject('Nuova Testimonianza dal sito Nomade a Quattro Zampe');
        });

        return redirect('/nocancer')->with('success', 'Grazie per aver condiviso la tua storia 💖');
    }
}
