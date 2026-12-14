<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Model
{
    protected $fillable = ['name', 'email', 'status_id'];

    public function blogs(): HasMany
    {
        return $this->hasMany(Blog::class);
    }

    public function status(){
        return $this->belongsto(Status::class)->withDefault();
    }
}