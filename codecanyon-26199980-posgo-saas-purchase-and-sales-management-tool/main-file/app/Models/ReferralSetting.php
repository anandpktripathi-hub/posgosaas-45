<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReferralSetting extends Model
{
    // use HasFactory;
    protected $fillable = [
        'setting_status',
        'commission_percentage',
        'threshold_amt',
        'settings_guidelines',
        'created_by',
    ];


    // private static $fetchsettings = null;

    // public static function settings()
    // {
    //     if (is_null(self::$fetchsettings)) {
    //         $data = ReferralSetting::get();
    //         self::$fetchsettings = $data;
    //     }

    //     $settings = [
    //         "setting_status" => "on",
    //         "commission_percentage" => "",
    //         "threshold_amt" => "",
    //         "settings_guidelines"=>'test',
    //     ];

    //     foreach(self::$fetchsettings as $row)
    //     {
    //         $settings[$row->name] = $row->value;
    //     }

    //     return $settings;
    // }
}
