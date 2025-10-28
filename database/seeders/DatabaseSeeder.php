<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {


        $this ->call(UserSeeder::class);
        $this ->call(GenderSeeder::class);
        $this ->call(locationSeeder::class);
        $this ->call(PostionSeeder::class);
        $this ->call(AdsGateSeeder::class);
        $this ->call(ResidenceStatusSeeder::class);
        $this ->call(OrderStatusSeeder::class);
        $this ->call(InterviewStatusSeeder::class);
        $this ->call(RatingStatusSeeder::class);








    }
}
