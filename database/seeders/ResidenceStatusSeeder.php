<?php

namespace Database\Seeders;

use App\Models\ResidenceStatus;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ResidenceStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $residence_status_datas = [ 
            [
                'ar'=> 'سـاريـة'
            ],
            [
                'ar'=> 'مـنـتـهـيـة'
            ],
            [
                'ar'=> 'فـتـرة سـمـاح  '
            ]
         ];

         
        DB::table('residence_status')->delete();

        foreach($residence_status_datas as $data)
        {
            ResidenceStatus::create([
            
                'residence_status_name' => $data['ar']
            ]);
        }
    }
}
