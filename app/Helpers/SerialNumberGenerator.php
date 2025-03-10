<?php 

namespace App\Helpers;

use App\Models\Order;
use App\Models\Client;

class SerialNumberGenerator
{
    /**
     * توليد رقم تسلسلي للطلب بناءً على اسم العميل
     *
     * @param int $clientId
     * @return string
     */
    // public static function generateOrderSerial($clientId)
    // {
    //     // ✅ الحصول على اسم العميل
    //     $client = Client::findOrFail($clientId);
    //     $clientName = strtoupper(substr($client->client_name, 0, 3)); // أول 3 أحرف من اسم العميل

    //     // ✅ جلب آخر ID للطلبات لإنشاء تسلسل
    //     $lastOrder = Order::latest('id')->first();
    //     $serialNumber = $lastOrder ? $lastOrder->id + 1 : 1;

    //    
    
    public static function generateOrderSerial()
{
    // ✅ جلب آخر ID للطلبات لإنشاء تسلسل
    $lastOrder = Order::latest('id')->first();
    $serialNumber = $lastOrder ? $lastOrder->id + 1 : 1;

    // ✅ تكوين الرقم التسلسلي النهائي بدون اسم العميل
    return 'ORD-' . str_pad($serialNumber, 5, '0', STR_PAD_LEFT);
}

}
