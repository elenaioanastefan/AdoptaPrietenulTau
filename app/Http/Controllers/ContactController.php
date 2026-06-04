<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\Pet;


class ContactController extends Controller
{
    public function edit(Request $request)
    {
        return view('pets.contact', ['user' => $request->user()]);
    }

    public function showContactForm($petId)
    {
        // Găsește animalul după ID
        $pet = Pet::find($petId);
        dd($pet);

        if (!$pet) {
            // Handle the case where the pet is not found
            abort(404, 'Animal not found');
        }

        // Returnează view-ul cu datele despre animal
        return view('contact', ['pet' => $pet]);
    }

    public function sendEmail(Request $request)
    {
        // Validarea datelor de input
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'message' => 'required|string',
        ]);

        // Încercarea de a trimite emailul
        try {
            Mail::send('emails.contact', [
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'messageContent' => $request->input('message'),
            ], function ($message) use ($request) {
                $message->to('elena.ioana.stefan12@gmail.com')
                        ->subject('Mesaj de Contact');
            });

            // Redirecționare cu mesaj de succes
            return redirect()->route('contact.edit')
                             ->with('success', 'Mesajul tău a fost trimis cu succes!');
        } catch (\Exception $e) {
            // Redirecționare cu mesaj de eroare
            return redirect()->route('contact.edit')
                             ->with('error', 'A apărut o eroare la trimiterea mesajului.');
        }
    }
}

