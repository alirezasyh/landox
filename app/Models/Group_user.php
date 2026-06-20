<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Group_user extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'customer_id',
        'group_id',
    ];

    public function user(): HasOne
    {
        return $this->hasOne(Customers::class,'id','customer_id');
    }
    public function group(): HasOne
    {
        return $this->hasOne(Groups::class,'id','group_id');
    }
}

