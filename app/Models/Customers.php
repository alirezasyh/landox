<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Customers extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'phone',
        'gender',
        'birthday',
        'score',
    ];
    
    public function getShop(): HasOne
    {
        return $this->hasOne(User::class,'id','user_id');
    }


    public function shopping(): HasMany
    {
        return $this->hasMany(shoping_history::class,'customer_id');
    }

    public function groups(): HasMany
    {
        return $this->hasMany(Group_user::class,'customer_id');
    }
}
