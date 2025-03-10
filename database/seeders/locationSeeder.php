<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class locationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $location_datas = [ 
            [
                'ar'=> 'الهرم'
            ],
            [
                'ar'=> 'التقاطع'
            ],
            [
                'ar'=> 'الصينية المركزية '
            ],
            [
                'ar'=> 'الطريق السريع '
            ],
            [
                'ar'=> 'معمار المرشدي'
            ],
         ];

         
        DB::table('locations')->delete();

        foreach($location_datas as $data)
        {
            Location::create([
            
                'location_name' => $data['ar']
            ]);
        }
    }
}
