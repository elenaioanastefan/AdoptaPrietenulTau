<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // DB::table('pets')->insert([
        //     'user_id' => 1,
        //     'pet_name' => 'Billy',
        //     'age' => 'adult',
        //     'gender' => 'male',
        //     'animal_type' => 'dog',
        //     'color' => 'gray',
        //     'coat_length' => 'medium',
        //     'pet_image' => 'pet_default.png',
        //     'is_adopted' => '0',
        //     'description' => 'cute'
        // ]);
        
    }
}
