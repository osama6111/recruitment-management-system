<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $city_data = [ 
            [
                'ar'=> 'الرياض'
            ],
            [
                'ar'=> 'الدمام'
            ],
            [
                'ar'=> 'الخبر'
            ],
            [
                'ar'=> 'الكفرة'
            ],
         ];

         
        DB::table('cities')->delete();

        foreach($city_data as $data)
        {
            City::create([
            
                'city_name' => $data['ar']
            ]);
        }
    }
}
