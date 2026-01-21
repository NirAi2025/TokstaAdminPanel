<?php

namespace App\Models;

use App\Traits\HasRolesAndPermissions;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Laravel\Passport\HasApiTokens;
use Webpatser\Uuid\Uuid;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, HasRolesAndPermissions, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    public static function boot()
    {
        parent::boot();
        self::creating(function ($model) {
            $model->uuid = (string) Uuid::generate(4);
        });

        // Add this global scope
        // static::addGlobalScope('notBlockedByAuth', function (Builder $builder) {
        //     if (Auth::check()) {
        //         $blockedIds = DB::table('user_block')
        //             ->where('user_id', Auth::id())
        //             ->pluck('blocked_id')
        //             ->toArray();
        //         if (!empty($blockedIds)) {
        //             $builder->whereNotIn('id', $blockedIds);
        //         }
        //     }
        // });
    }

    protected $appends = ['image_path', 'product_image_path', 'post_image_path'];

    protected $guarded = [];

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
        'password' => 'hashed',
    ];

    public function getImagePathAttribute()
    {
        $filePath = 'storage/profile/'.$this->profile_image;
        if (! $this->profile_image || ! file_exists(public_path($filePath))) {
            return asset('assets/media/avatars/blank.png');
        }

        return asset($filePath);
    }

    public function getProductImagePathAttribute()
    {
        $filePath = 'storage/profile/'.$this->product_image;
        if (! $this->product_image || ! file_exists(public_path($filePath))) {
            return null;
        }

        return asset($filePath);
    }

    public function getPostImagePathAttribute()
    {
        $filePath = 'storage/profile/'.$this->post_image;
        if (! $this->post_image || ! file_exists(public_path($filePath))) {
            return null;
        }

        return asset($filePath);
    }

    public function followings()
    {
        return $this->belongsToMany(User::class, 'followers', 'follower_id', 'following_id');
    }

    public function followers()
    {
        return $this->belongsToMany(User::class, 'followers', 'following_id', 'follower_id');
    }

    public function userLikes(): BelongsToMany
    {
        return $this->belongsToMany(FeedWithPost::class, 'user_likes');
    }

    public function posts()
    {
        return $this->hasMany(FeedWithPost::class, 'user_id');
    }

    public function reels()
    {
        return $this->hasMany(Reel::class, 'user_id');
    }

    public function stories()
    {
        return $this->hasMany(Story::class, 'user_id');
    }

    public function permanent_stories()
    {
        return $this->hasMany(PermanentStory::class, 'user_id');
    }

    public function blockedUsers()
    {
        return $this->belongsToMany(User::class, 'user_block', 'user_id', 'blocked_id');
    }

    public function blockedByUsers()
    {
        return $this->belongsToMany(User::class, 'user_block', 'blocked_id', 'user_id');
    }

    public function links()
    {
        return $this->hasMany(UserLink::class, 'user_id');
    }

    public function categories()
    {
        return $this->hasMany(Category::class, 'user_id')->where('type', 2);
    }
}
