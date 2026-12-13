<?php

namespace Modules\Setting\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Picture;
use Modules\Setting\Entities\Currency;
use Modules\Setting\Entities\Language;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Application extends Model
{
    use HasFactory;    
    use LogsActivity;

    protected $fillable = [
        'currency_id',
        'country_id',
        'currency_title',
        'title',
        'phone',
        'timezone',
        'email',
        'logo',
        'favicon',
        'sidebar_logo',
        'sidebar_collapsed_logo',
        'login_image',
        'address',
        'website',
        'prefix',
        'tax_no',
        'fixed_date',
        'rtl_ltr',
        'return_type',
        'language_id',
        'footer_text',
        'negative_amount_symbol',
        'floating_number',
        'status',
        'vat_setting',
        'vat_calculation'
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('Setting (Application)')
            ->setDescriptionForEvent(fn(string $eventName) => "Application {$eventName}")
            ->logAll();
    }
    
    public function picture(){
        return $this->morphOne(Picture::class, 'imageable');
    }

    public function currency(){
        return $this->belongsTo(Currency::class);
    }

    public function language(){
        return $this->belongsTo(Language::class);
    }

}
