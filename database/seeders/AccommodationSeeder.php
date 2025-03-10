<?php

namespace Database\Seeders;

use App\Models\Accommodation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AccommodationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $accommodation_datas = [ 
            [
                'ar'=> 'الرياض'
            ],
            [
                'ar'=> 'المهندسين'
            ],
            [
                'ar'=> 'الكفرة  '
            ],
            [
                'ar'=> 'شرم  '
            ],
         ];

         
        DB::table('accommodations')->delete();

        foreach($accommodation_datas as $data)
        {
            Accommodation::create([
            
                'accommodation_name' => $data['ar']
            ]);
        }
    }
}
