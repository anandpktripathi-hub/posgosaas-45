<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'name',
        'value',
        'created_by',
    ];


    // private static $fetchsettings = null;

    // public static function settings()
    // {
    //     if (is_null(self::$fetchsettings)) {
    //         $data = Setting::get();
    //         self::$fetchsettings = $data;
    //     }

    //     $settings = [
    //         "setting_status" => "on",
    //         "commission_percentage" => "test",
    //         "threshold_amt" => "",
    //         "settings_guidelines"=>'',
    //     ];

    //     foreach(self::$fetchsettings as $row)
    //     {
    //         $settings[$row->name] = $row->value;
    //     }

    //     return $settings;
    // }
}
