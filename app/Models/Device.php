<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Device extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'mac',
        'code',
    ];
    public function getUser(): HasOne
    {
        return $this->hasOne(User::class,'id','user_id');
    }
}
