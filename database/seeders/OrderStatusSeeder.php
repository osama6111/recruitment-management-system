<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderStatus;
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
                'en' => 'In Progress',
                'tag' => 'text-primary'
            ],
            [
                'en' => 'Pending',
                'tag' => 'text-info'
            ],
            [
                'en' => 'Completed',
                'tag' => 'text-success'
            ],
            [
                'en' => 'Rejected',
                'tag' => 'text-danger'
            ]
        ];
        

         
        DB::table('order_status')->delete();
        // DB::table('order_status')->truncate();


        foreach($order_data as $data)
        {
            OrderStatus::create([
            
                'status_name' => $data['en'],
                'spinners' => $data['tag']

            ]);
        }
    }
}
