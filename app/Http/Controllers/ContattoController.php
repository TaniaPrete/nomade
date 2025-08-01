<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContattoController extends Controller
{
    public function mostra()
    {
        return view('contatti');
    }

    public function invia(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'nullable|string|max:100',
            'email' => 'required|email',
            'messaggio' => 'required|string',
        ]);

        $contenuto = "Nuovo messaggio dal sito Nomade a Quattro Zampe\n\n";
        $contenuto .= "Nome: " . ($validated['nome'] ?? 'Anonimo') . "\n";
        $contenuto .= "Email: " . $validated['email'] . "\n\n";
        $contenuto .= "Messaggio:\n" . $validated['messaggio'];

        Mail::raw($contenuto, function ($message) use ($validated) {
            $message->to('mariataniaprete@icloud.com') // ✅ Cambieremo con mail professionale
                    ->replyTo($validated['email'])
                    ->subject('📩 Nuovo messaggio da Nomade a Quattro Zampe');
        });

        return redirect('/contatti')->with('success', 'Messaggio inviato con successo! ✨');
    }
}
