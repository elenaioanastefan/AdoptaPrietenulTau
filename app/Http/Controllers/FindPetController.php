<?php

namespace App\Http\Controllers;

use App\Models\Pet; // Importă modelul Pet
use Illuminate\Http\Request;

class FindPetController extends Controller
{

    public function findDogs(Request $request)
    {
        // Preia filtrele din request
        $type = $request->get('type');
        $types = $request->get('types'); // Acum este un array de tipuri
        $gender = $request->get('gender');
        $age = $request->get('age');
        //$breed = $request->get('breed');
        $coat = $request->get('coat');
        $city = $request->get('city');

        // Construiește query-ul pentru a filtra animalele din baza de date
        $query = Pet::query();

        if ($type && $type !== 'any') {
            $query->where('animal_type', $type);
        }
        if ($types) {
            $typesArray = explode(',', $types); // Convertim string-ul în array
            $query->whereIn('animal_type', $typesArray); // Filtrează după tipurile specificate
        }
        if ($gender && $gender !== 'any') {
            $query->where('gender', $gender);
        }
        if ($age && $age !== 'any') {
            $query->where('age', $age);
        }
        // if ($breed && $breed !== 'any') {
        //     $query->where('breed', $breed);
        // }
        if ($coat && $coat !== 'any') {
            $query->where('coat_length', $coat);
        }
        if ($city && $city !== 'any') {
            $query->where('city', $city);
        }

        // Obține animalele filtrate
        $pets = $query->get();

        // Obține toate rasele pentru tipul selectat
        //$breeds = Pet::distinct()->pluck('breed');

        return view('pets.filter-pets', [
            'pets' => $pets,
            //'breeds' => $breeds,
            'user' => $request->user()
        ]);
    }

    public function petProfile($id, $type)
    {
        // Obține animalul după ID din baza de date
        //$pet = Pet::find($id);
        $pet = Pet::with('user')->find($id);

        if ($pet) {
            if ($type == 'profile') {
                return view('pets.pet-profile', compact('pet'));
            } else {
                return view('pets.contact-owner', compact('pet'));
            }
        } else {
            // Returnează o eroare sau o pagină de not found
            return abort(404, 'Pet not found');
        }
    }
}
