<?php

namespace Database\Seeders;

use App\Models\InterviewStatus;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InterviewStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $interview_datas = [ 
            [
                'ar'=> 'فـي الانـتـظـار '
            ],
            [
                'ar'=> 'قـفـل الـمـقـابـلة '
            ]
         ];

         
        DB::table('interview_status')->delete();

        foreach($interview_datas as $data)
        {
            InterviewStatus::create([
            
                'interview_sataus_name' => $data['ar']
            ]);
        }
    }
}
