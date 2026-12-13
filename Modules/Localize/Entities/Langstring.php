<?php

namespace Modules\Localize\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Langstring extends Model
{
    use HasFactory;
    use LogsActivity;

    protected $guarded = [];
    
    
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('Language')
            ->setDescriptionForEvent(fn(string $eventName) => "You have {$eventName} a language phrase")
            ->logAll();
    }
}
