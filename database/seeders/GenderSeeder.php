<?php

namespace Database\Seeders;

use App\Models\Gender;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GenderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $genders = [ 
            [
                'en' => 'Male'
            ],
            [
                'en' => 'Female'
            ],
        ];
        

         
        DB::table('genders')->delete();

        foreach($genders as $gender)
        {
            Gender::create([
            
                'gender_name' => $gender['en']
            ]);
        }
    
    }
}
