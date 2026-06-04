<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Mail\ContactMail;
use App\Models\Message;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class UsersController extends Controller
{
    public function edit(Request $request){
        $users=User::all();
        return view('pets.users',['user'=>$request->user(),'users'=>$users]);
    }
    public function update(Request $request){
        // Validarea datelor de intrare
        $this->validate($request,[
            'fnameEdit'=>'required|string',
            'lnameEdit'=>'required|string',
            'emailEdit'=>'required|email',
            'phoneEdit'=>'required|digits:10|numeric',
            'addressEdit'=>'required|string',
            'cityEdit'=>'required|string',
            'provinceEdit'=>'required',
            'postalcodeEdit' => 'nullable|string|min:5|max:10'

        ]);

        $user=User::find($request->get('idEdit'));

        $user->fname=$request->get('fnameEdit');
        $user->lname=$request->get('lnameEdit');
        $user->email=$request->get('emailEdit');
        $user->phone=$request->get('phoneEdit');
        $user->street=$request->get('addressEdit');
        $user->city=$request->get('cityEdit');
        $user->province=$request->get('provinceEdit');
        $user->postal_code = strtoupper($request->get('postalcodeEdit'));


        $user->save();
        // Redirecționează utilizatorul înapoi la pagina de editare cu un mesaj de succes
        return redirect()->route('users.edit')->with('status', 'user-profile-updated');
    }

    public function destroy(Request $request)
    {
        $userId = $request->get('id');

        // Verifică dacă utilizatorul există
        $user = User::find($userId);
        if ($user) {
            if ($user->is_admin) {
                return redirect()->route('users.destroy')->with('error', 'Nu poți șterge un utilizator admin');
            }
            $pets = \App\Models\Pet::where('user_id', $user->id)->get();
            foreach ($pets as $pet) {
                \App\Models\Characteristic::where('pet_id', $pet->id)->delete();
            }
            $pets->each->delete();
            $user->delete();
            return redirect()->route('home')->with('status', 'Profilul a fost șters cu succes');

        } else {
            return redirect()->route('home')->with('error', 'Utilizatorul nu a fost găsit');
        }
    }

    public function sendEmail(Request $request, $type) {
        if ($type == 'admin') {
            $mail = '';
        } else {
            $mail = $request->receiver_email;
        }
        $details = [
            'name' => $request->name,
            'email' => $request->email,
            'message' => $request->message,
        ];
        Message::insert($details);
        Mail::to($mail)->send(new ContactMail($details));
        return redirect()->back()->with('status', 'email-sent');
    }
}
