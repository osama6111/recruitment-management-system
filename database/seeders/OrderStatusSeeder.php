<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderStatus;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrderStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $order_data = [ 
            [
                'ar'=> 'جاري العمل علية'
            ],
            [
                'ar'=> 'طلب معلق '
            ],
            [
                'ar'=> 'طلب مكتمل  '
            ],
            [
                'ar'=> 'طلب مرفوض '
            ]
         ];

         
        DB::table('order_status')->delete();
        // DB::table('order_status')->truncate();


        foreach($order_data as $data)
        {
            OrderStatus::create([
            
                'status_name' => $data['ar']
            ]);
        }
    }
}
