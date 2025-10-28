<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkerDetail extends Model 
{

    protected $table = 'worker_details';

    protected $fillable = [
                                'worker_id',
                                'dop', 
                                'gender_id', 
                                'phone_number', 
                                'nationality', 
                                'postion_id', 
                                'number_of_transfer', 
                                'location', 
                                'current_salary', 
                                'asking_sallary', 
                                'accommodation', 
                                'IBAN', 
                                'email', 
                                'outsource_reference',
                                'ads_gate_id',
                                'cv_file',
                                'profile_image',
                                'user_id',

                            ];

    protected $primaryKey = 'id';
    public $timestamps = true;

    public function nationality()
    {
        return $this->belongsTo(Nationality::class, 'nationality_id', 'id');
    }
    public function potition()
    {
        return $this->belongsTo(Postion::class, 'postion_id', 'id');
    }
    public function ads_gate()
    {
        return $this->belongsTo(AdsGate::class, 'ads_gate_id', 'id');
    }

}