<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;
    protected $fillable=[
        'user_id',
        'plan_id',
        'plan_price',
        'commission_percentage',
        'commission_amount',
        'referral_code',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function referralSetting()
    {
        return $this->hasOne(ReferralSetting::class);
    }

    public function getCompany()
    {
        return $this->hasOne('App\Models\User', 'reference_code','referral_code');
    }
}
