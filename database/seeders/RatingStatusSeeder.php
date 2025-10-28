<?php

namespace Database\Seeders;

use App\Models\RatingStatus;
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
                'en' => 'Pending'
            ],
            [
                'en' => 'Accepted'
            ],
            [
                'en' => 'Refund'
            ],
            [
                'en' => 'Contracted'
            ]
        ];
        

         
        DB::table('ratings')->delete();

        foreach($rating_datas as $data)
        {
            RatingStatus::create([
            
                'rating_status_name' => $data['en']
                
            ]);
        }
        
    }
}
