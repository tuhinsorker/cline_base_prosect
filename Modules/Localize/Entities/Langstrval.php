<?php

namespace Modules\Localize\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Langstrval extends Model
{
    use HasFactory;
    use LogsActivity;

    protected $guarded = [];
        
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('Language')
            ->setDescriptionForEvent(fn(string $eventName) => "You have {$eventName} a phrase value")
            ->logAll();
    }
    public function localize()
    {
        return $this->belongsTo(Localize::class);
    }
    public function langstring()
    {
        return $this->belongsTo(Langstring::class);
    }
    public function language()
    {
        return $this->belongsTo(Language::class, 'localize_id', 'id');
    }

}
