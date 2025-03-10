<?php

namespace Database\Seeders;

use App\Models\AdsGate;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdsGateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $Ads_data = [ 
            [
                'ar'=> ' فـيـسـبـوك '
            ],
            [
                'ar'=> 'إنـسـتـغـرام'
            ],
            [
                'ar'=> 'تـيـك تـوك'
            ],
            [
                'ar'=> 'تـويـتـر'
            ],
            [
                'ar'=> 'صـديـق'
            ],
            [
                'ar'=> 'غـيـر ذلـك'
            ],
         ];

         
        DB::table('ads_gates')->delete();

        foreach($Ads_data as $data)
        {
            AdsGate::create([
            
                'ads_gate_name' => $data['ar']
            ]);
        }
    
    }
}
