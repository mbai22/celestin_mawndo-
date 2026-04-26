<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail; // ✅ Import Mail correctement
use App\Mail\ContactMail; // ✅ Import de ton Mailable

class ContactController extends Controller
{
    public function send(Request $request)
    {
        // ✅ Validation des champs
        $request->validate([
            'name'    => 'required',
            'email'   => 'required|email',
            'message' => 'required',
        ]);

        // ✅ Envoi de l'email
        Mail::to('fakirkhalimo@gmail.com')->send(new ContactMail($request->all()));

        // ✅ Retour avec message de succès
        return back()->with('success', 'Message envoyé avec succès !');
    }
}
