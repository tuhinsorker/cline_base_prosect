<?php

namespace Modules\Setting\Entities;

use Spatie\Activitylog\LogOptions;
use Illuminate\Support\Facades\Cache;
use Modules\Setting\Entities\Country;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Currency extends Model
{
    use HasFactory;
        use LogsActivity;
        const CACHE_KEY = 'currency';

    protected $fillable = ['country_id', 'symbol', 'title' , 'status'];
    
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('Setting (Currency)')
            ->setDescriptionForEvent(fn(string $eventName) => "You have {$eventName} a currency")
            ->logAll();
    }

    public function country(){
        return $this->belongsTo(Country::class);
    }



    public static function getCacheInfo(){
        $data = Cache::rememberForever(self::CACHE_KEY, function () {
            $info = Currency::get();
            return $info;
        });
        return $data;
    }


    protected static function boot()
    {
        parent::boot();
        self::creating(function($model) {
            self::resetCacheInfo(self::CACHE_KEY);
        });
        self::updating(function($model) {
            self::resetCacheInfo(self::CACHE_KEY);
        });
    
    }

    public static function resetCacheInfo($key){
        Cache::forget($key);
    }



}
