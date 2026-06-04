<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Pet;
use App\Models\User;
use App\Models\Characteristic;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;

class PetsController extends Controller
{
    public function edit(Request $request)
    {
        $age=['Pui','Tânăr','Adult','Senior'];
        $gender=['Mascul','Femelă'];
        $characteristics = ['Vaccinat complet','Deparazitat intern','Deparazitat extern',
            'Sterilizat/Castrat','Microcip implantat','Fără boli cronice',
            'Alergii cunoscute','Necesită tratament special'
        ];
        $animal_types=['Cățel','Pisică','Iepure','Pasăre','Pește','Altul'];
        $coat_lengths=['Fără păr','Scurt','Mediu','Lung'];

        $pets=Pet::with('characteristics')->get();
        return view('pets.pets',[
            'ages'=>$age,
            'genders'=>$gender,
            'characteristics'=>$characteristics,
            'animal_types'=>$animal_types,
            'coat_lengths'=>$coat_lengths,
            'user' => $request->user(),
            'pets'=>$pets,
        ]);
    }

    public function update(Request $request){
        // Validation
        $this->validate($request,[
            'petnameEdit' => 'required|string',
            'ageEdit' => 'required',
            'genderEdit' => 'required|string',
            'animalTypeEdit' => 'required|string',
            'colorEdit' => 'required|string',
            'characteristic' => 'required',
            'coatEdit' => 'required|string',
            'statusEdit'=>'required|string',
            'descriptionEdit' => 'required|string',
            'pet_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
            
        ]);
        
        // Find pet by id
        $pet=Pet::find($request->get('idEdit'));
        if ($request->hasFile('pet_image')) {
            // Șterge vechea imagine dacă există
            $destination = 'uploads/'.$pet->pet_image;
            if(File::exists($destination) && $pet->pet_image != 'default.jpg') {
                File::delete($destination);
            }
            
            $imagePath = time() . $request->pet_image->getClientOriginalName();
            $request->pet_image->move(public_path('uploads'), $imagePath);
            $pet->pet_image = $imagePath;
        }
        

        $pet->pet_name=$request->get('petnameEdit');
        $pet->age=$request->get('ageEdit');
        $pet->gender=$request->get('genderEdit');
        $pet->animal_type=$request->get('animalTypeEdit');
        $pet->color=$request->get('colorEdit');
        $pet->coat_length=$request->get('coatEdit');
        $pet->is_adopted=$request->get('statusEdit');
        $pet->description=$request->get('descriptionEdit');

        
        $pet->save();
        
        // First delete all the characteristics for that pet_id then insert new records
        Characteristic::where('pet_id',$request->get('idEdit'))->delete();
        $data = [];
        foreach ($request->characteristic as $c) {
            $data[] = [
                'pet_id' => $request->get('idEdit'),
                'characteristic' => $c,
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::now()->format('Y-m-d H:i:s')
            ];
        }
        DB::table('characteristics')->insert($data);
        return redirect()->route('pets.edit')->with('status', 'pet-updated');
    }

    public function destroy(Request $request){
        Characteristic::where('pet_id',$request->get('pet_id'))->delete();
        $pet=Pet::find($request->get('pet_id'));
        
        // Delete pet image from file system
        $destination='uploads/'.$pet->pet_image;
        if(File::exists($destination)){
            File::delete($destination);
        }   
        $pet->delete();
        return redirect()->route('pets.edit')->with('status', 'pet-deleted');
    }

    public function filter(Request $request)
    {
        $query = Pet::query();

        if ($request->filled('animal_type')) {
            $query->where('animal_type', $request->animal_type);
        }
        
        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }
        // Filtrare după oraș
        if ($request->filled('city')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('city', $request->city);
            });
        }

        if ($request->filled('age')) {
            $query->where('age', $request->age);
        }

        if ($request->filled('is_adopted')) {
            $query->where('is_adopted', $request->is_adopted);
        }

        if ($request->has('type') && $request->type != '') {
            $types = explode(',', $request->type);
            if (count($types) == 1) {
                $query->where('animal_type', $types[0]);
            } else {
                $query->whereIn('animal_type', $types);
            }
        }
        

        $pets = $query->get();
        $cities = User::whereHas('pets')->distinct()->orderBy('city')->pluck('city');

        return view('pets.filter-pets', compact('pets', 'cities'));
    }

}