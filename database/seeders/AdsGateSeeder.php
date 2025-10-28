<?php

namespace Database\Seeders;

use App\Models\AdsGate;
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
                'en' => 'Facebook'
            ],
            [
                'en' => 'Instagram'
            ],
            [
                'en' => 'TikTok'
            ],
            [
                'en' => 'Twitter'
            ],
            [
                'en' => 'Friend'
            ],
            [
                'en' => 'Other'
            ],
        ];
        

         
        DB::table('ads_gates')->delete();

        foreach($Ads_data as $data)
        {
            AdsGate::create([
            
                'ads_gate_name' => $data['en']
            ]);
        }
    
    }
}
