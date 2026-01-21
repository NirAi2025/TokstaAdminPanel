<?php

namespace App\Models;

use Webpatser\Uuid\Uuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Broadcast extends Model
{
    use HasFactory, SoftDeletes;

    public static function boot()
    {
        parent::boot();
        self::creating(function ($model) {
            $model->uuid = (string) Uuid::generate(4);
        });
    }
    protected $guarded  = [];

    protected $appends = ['file_path'];

    public function getFilePathAttribute()
    {
        $filePath = 'storage/broadcast/' . $this->image;
        if (!$this->image || !file_exists(public_path($filePath))) {
            return null;
        }
        return asset($filePath);
    }
}
