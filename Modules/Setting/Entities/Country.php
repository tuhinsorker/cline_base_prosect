<?php

namespace Modules\Setting\Entities;

use Illuminate\Support\Str;
use Spatie\Activitylog\LogOptions;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Country extends Model
{
    use HasFactory, SoftDeletes;
    use LogsActivity;

    const CACHE_KEY = 'countries';
    const CACHE_KEY_ONE = 'countries_all';

    protected $fillable = ['country_name', 'country_code', 'is_active'];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('Setting (Country)')
            ->setDescriptionForEvent(fn(string $eventName) => "You have {$eventName} a country")
            ->logAll();
    }

    public static function getCacheInfo(){
        $data = Cache::rememberForever(self::CACHE_KEY, function () {
            $info = Country::get(['id', 'country_name as name']);
            return $info;
        });
        return $data;
    }

    public static function getCacheAllCountry(){
        $data = Cache::rememberForever(self::CACHE_KEY_ONE, function () {
            $info = Country::All();
            return $info;
        });
        return $data;
    }


    protected static function boot()
    {
        parent::boot();
        if(Auth::check()){
            self::creating(function($model) {
                $model->uuid = (string) Str::uuid();
                $model->created_by = Auth::id();
                self::resetCacheInfo(self::CACHE_KEY);
                self::resetCacheInfo(self::CACHE_KEY_ONE);
            });

            self::updating(function($model) {
                $model->updated_by = Auth::id();
                self::resetCacheInfo(self::CACHE_KEY);
                self::resetCacheInfo(self::CACHE_KEY_ONE);
            });
        }
    }

    public static function resetCacheInfo($prefix){
        Cache::forget($prefix);
    }


}
