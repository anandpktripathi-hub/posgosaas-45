<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_id',
        'name',
        'email',
        'card_number',
        'card_exp_month',
        'card_exp_year',
        'plan_name',
        'plan_id',
        'price',
        'price_currency',
        'txn_id',
        'payment_type',
        'payment_status',
        'receipt',
        'user_id',
    ];

    public function appliedCoupon()
    {
        return $this->hasOne('App\Models\UsersCoupons', 'order_id', 'order_id')->with('coupon_detail');
    }

    public static function totalOrders()
    {
        return Order::count();
    }

    public static function totalOrdersPrice()
    {
        $admin_payment_setting = \App\Models\Utility::getAdminPaymentSetting();
        return isset($admin_payment_setting['currency_symbol']) ? $admin_payment_setting['currency_symbol'].number_format(Order::sum('price')) : '$'.number_format(Order::sum('price'));
    }
    public function total_coupon_used()
    {
        return $this->hasOne('App\Models\UsersCoupons', 'order_id', 'order_id');
    }
}
