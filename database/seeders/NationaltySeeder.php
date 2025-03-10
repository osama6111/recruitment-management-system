<?php

namespace Database\Seeders;

use App\Models\Nationality;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NationaltySeeder extends Seeder
{
    
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $nationals = [

            [

                'en'=> 'Algerian',
                'ar'=> 'جزائري'
            ],
            [

                'en'=> 'Bahraini',
                'ar'=> 'بحريني'
            ],
            [

                'en'=> 'Cape Verdean',
                'ar'=> 'الرأس الأخضر'
            ],
            [

                'en'=> 'Cypriot',
                'ar'=> 'قبرصي'
            ],
            [

                'en'=> 'Djiboutian',
                'ar'=> 'جيبوتي'
            ],
            [

                'en'=> 'Egyptian',
                'ar'=> 'مصري'
            ],
            [

                'en'=> 'Eritrean',
                'ar'=> 'إريتيري'
            ],
            [

                'en'=> 'Ethiopian',
                'ar'=> 'أثيوبي'
            ],
            [

                'en'=> 'Indian',
                'ar'=> 'هندي'
            ],
            [

                'en'=> 'Iraqi',
                'ar'=> 'عراقي'
            ],
            [

                'en'=> 'Jordanian',
                'ar'=> 'أردني'
            ],
            [

                'en'=> 'Kenyan',
                'ar'=> 'كيني'
            ],
            [

                'en'=> 'Kuwaiti',
                'ar'=> 'كويتي'
            ],
            [

                'en'=> 'Lebanese',
                'ar'=> 'لبناني'
            ],
            [

                'en'=> 'Libyan',
                'ar'=> 'ليبي'
            ],
            [

                'en'=> 'Macedonian',
                'ar'=> 'مقدوني'
            ],
            [

                'en'=> 'Malagasy',
                'ar'=> 'مدغشقري'
            ],
            [

                'en'=> 'Malaysian',
                'ar'=> 'ماليزي'
            ],

            [

                'en'=> 'Malian',
                'ar'=> 'مالي'
            ],
            [

                'en'=> 'Mauritanian',
                'ar'=> 'موريتانيي'
            ],
            [

                'en'=> 'Montserratian',
                'ar'=> 'مونتسيراتي'
            ],
            [

                'en'=> 'Moroccan',
                'ar'=> 'مغربي'
            ],
            [

                'en'=> 'Mozambican',
                'ar'=> 'موزمبيقي'
            ],
            [

                'en'=> 'Nigerien',
                'ar'=> 'نيجيري'
            ],
            [

                'en'=> 'Nigerian',
                'ar'=> 'نيجيري'
            ],
            [

                'en'=> 'Omani',
                'ar'=> 'عماني'
            ],
            [

                'en'=> 'Pakistani',
                'ar'=> 'باكستاني'
            ],
            [

                'en'=> 'Palestinian',
                'ar'=> 'فلسطيني'
            ],
            [

                'en'=> 'Filipino',
                'ar'=> 'فلبيني'
            ],
            [

                'en'=> 'Qatari',
                'ar'=> 'قطري'
            ],
            [

                'en'=> 'Saudi Arabian',
                'ar'=> 'سعودي'
            ],
            [

                'en'=> 'Senegalese',
                'ar'=> 'سنغالي'
            ],
            [

                'en'=> 'Solomon Island',
                'ar'=> 'جزر سليمان'
            ],
            [

                'en'=> 'South African',
                'ar'=> 'أفريقي'
            ],
            [

                'en'=> 'South Sudanese',
                'ar'=> 'سوادني جنوبي'
            ],
            [

                'en'=> 'Sudanese',
                'ar'=> 'سوداني'
            ],
            [

                'en'=> 'Syrian',
                'ar'=> 'سوري'
            ],
            [

                'en'=> 'Tanzanian',
                'ar'=> 'تنزانيي'
            ],
            [

                'en'=> 'Tunisian',
                'ar'=> 'تونسي'
            ],
            [

                'en'=> 'Turkish',
                'ar'=> 'تركي'
            ],
            [

                'en'=> 'Turkmen',
                'ar'=> 'تركمانستاني'
            ],
            [

                'en'=> 'Ugandan',
                'ar'=> 'أوغندي'
            ],
            [

                'en'=> 'Emirati',
                'ar'=> 'إماراتي'
            ],
            [

                'en'=> 'British',
                'ar'=> 'بريطاني'
            ],
            [
                'ar'=> 'فوتوني'
            ],
            [
                'ar'=> 'صحراوي'
            ],
            [
                'ar'=> 'يمني'
            ]
        ];


        DB::table('nationalities')->delete();

        foreach($nationals as $nationalty)
        {
            Nationality::create([
            
                'nationality_name' => $nationalty['ar']
            ]);
        }
        //
    }
}
