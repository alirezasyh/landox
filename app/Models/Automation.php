<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Automation extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'customer_id',
        'text',
        'date',
        'time',
        'period',
        'sid',
        'state',
    ];

    public function getUser(): HasOne
    {
        return $this->hasOne(User::class,'id','user_id');
    }

    public function getCustomer(): HasOne
    {
        return $this->hasOne(Customers::class,'id','customer_id');
    }
}
