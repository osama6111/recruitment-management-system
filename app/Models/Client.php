<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model 
{

    protected $table = 'clients';
    protected $fillable = ['client_name', 'company', 'phone_number', 'field', 'VAT_number', 'CR_upoad'];
    protected $primaryKey = 'id';   
    public $timestamps = true;

    // public function company()
    // {
    //     return $this->belongsTo(Company::class);
    // }

    // public function field()
    // {
    //     return $this->belongsTo(Field::class);
    // }

    public function orders()
    {
        return $this->hasMany(Order::class, 'client_id');
    }
    


    public function getClientsFileAttribute()
    {
        if(false !== $this ->CR_upoad)
        {
            return asset('storage/'. $this ->CR_upoad);
        }
    }


    protected static function boot()
{
    parent::boot();

    static::deleting(function ($client) {
        // 1️⃣ جلب جميع الطلبات المرتبطة بالعميل
        $orders = $client->orders;

        // 2️⃣ جمع جميع المعرفات التي تحتاج حذفها بترتيب صحيح
        $ratingIds = collect();
        $interviewIds = collect();

        $orders->each(function ($order) use (&$ratingIds, &$interviewIds) {
            $ratingIds = $ratingIds->merge($order->ratings()->pluck('id')->toArray());
            $interviewIds = $interviewIds->merge($order->interviews()->pluck('id')->toArray());

            // حذف جميع البيانات المرتبطة بالطلب
            $order->orderComments()->delete();
            $order->orderCompletions()->delete();
            $order->orderDetails()->delete();
            $order->orderPayments()->delete();
            $order->orderRejections()->delete();
            $order->rejections()->delete();
            $order->rejectionArray()->delete();
            $order->ratingArrays()->delete();
            $order->acceptanceArrays()->delete();
            $order->interviewWorkers()->delete();
            $order->contracts()->delete(); // ✅ حذف العقود قبل حذف المقابلات
        });

        // 3️⃣ حذف جميع القبولات المرتبطة بالتقييمات
        if ($ratingIds->isNotEmpty()) {
            \App\Models\Acceptance::whereIn('rating_id', $ratingIds)->delete();
        }

        // 4️⃣ حذف جميع التقييمات
        if ($ratingIds->isNotEmpty()) {
            \App\Models\Rating::whereIn('id', $ratingIds)->delete();
        }

        // 5️⃣ حذف جميع العقود قبل حذف المقابلات
        if ($interviewIds->isNotEmpty()) {
            \App\Models\Contract::whereIn('interview_id', $interviewIds)->delete();
        }

        // 6️⃣ حذف جميع المقابلات بعد حذف العقود
        if ($interviewIds->isNotEmpty()) {
            \App\Models\Interview::whereIn('id', $interviewIds)->delete();
        }

        // 7️⃣ حذف جميع الطلبات المرتبطة بالعميل
        $orders->each->delete();
    });
}



}