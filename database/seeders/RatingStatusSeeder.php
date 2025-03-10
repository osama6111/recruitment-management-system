<?php

namespace Database\Seeders;

use App\Models\RatingStatus;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RatingStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rating_datas = [ 
            [
                'ar'=> 'في الانتظار'
            ],
            [
                'ar'=> 'تم القبول'
            ],
            [
                'ar'=> 'تم الرفض  '
            ],
            [
                'ar'=> 'تم التعاقد '
            ]
         ];

         
        DB::table('ratings')->delete();

        foreach($rating_datas as $data)
        {
            RatingStatus::create([
            
                'rating_status_name' => $data['ar']
                
            ]);
        }
        
    }
}
