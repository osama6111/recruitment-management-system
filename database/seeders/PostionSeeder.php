<?php

namespace Database\Seeders;

use App\Models\Postion;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PostionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $postion_datas = [ 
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

         
        DB::table('postions')->delete();

        foreach($postion_datas as $data)
        {
            Postion::create([
            
                'postion_name' => $data['ar']
            ]);
        }
        
    }
}
