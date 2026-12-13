<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Activitylog\LogOptions;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Cache;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Builder;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    // Roles and permissions are all on the web guard. API requests switch the default guard to "api"
    // (JWT); without this Spatie would look for api-guard permissions there and find none.
    protected $guard_name = 'web';

    use HasApiTokens, HasFactory, Notifiable, HasRoles, SoftDeletes;
    use LogsActivity;

    const CACHE_KEY = 'MyUser';
    const CACHE_KEY_ONE = 'MyUserOrderByName';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'full_name',
        'email',
        'password',
        'profile_image',
        'cover_image',
        'signature',
        'user_type_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

            self::creating(function($model) {
                $model->uuid = (string) Str::uuid();
                self::resetCacheInfo(self::CACHE_KEY);
                self::resetCacheInfo(self::CACHE_KEY_ONE);
            });

            self::updating(function ($model) { // Set the updated_by field to the authenticated user's ID
                self::resetCacheInfo(self::CACHE_KEY);
                self::resetCacheInfo(self::CACHE_KEY_ONE);
            });


        static::addGlobalScope('sortByLatest', function (Builder $builder) {
            $builder->orderByDesc('id');
        });
    }

    public static function getCacheUserInfo(){
        $data = Cache::rememberForever(self::CACHE_KEY, function () {
            $info = User::get();
            return $info;
        });
        return $data;
    }

    public static function getCacheUserInfoOrderByName(){
        $data = Cache::rememberForever(self::CACHE_KEY_ONE, function () {
            $info = User::orderBy('full_name')->get(['id', 'full_name']);
            return $info;
        });
        return $data;
    }


    public static function resetCacheInfo($prefix){
        Cache::forget($prefix);
    }


    public function admin(){
        if($this->user_type_id == 1){
         return true;
        } else {
         return false;
        }
    }

    //user all role
    public function userRole(){
        return $this->belongsToMany(Role::class,'model_has_roles','model_id','role_id');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('User')
            ->dontLogIfAttributesChangedOnly(['remember_token']);
    }

    public function getActivityDescriptionForEvent(string $eventName): string
    {
        if ($eventName === 'created') {
            return 'User registered';
        }
        if ($eventName === 'updated') {
            return 'User profile updated';
        }
        if ($eventName === 'deleted') {
            return 'User deleted';
        }
        if ($eventName === 'Login') {
            return 'User logged in';
        }
        if ($eventName === 'Logout') {
            return 'User logged out';
        }

        return '';
    }


    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims(): array
    {
        return ['user_type_id' => (int) $this->user_type_id];
    }
}
