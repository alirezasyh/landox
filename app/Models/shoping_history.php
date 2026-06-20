<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class shoping_history extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'customer_id',
        'price',
        'sms',
        'sms_text',
    ];

    public function user(): HasOne
    {
        return $this->hasOne(Customers::class,'id','customer_id');
    }
    public function services(): HasMany
    {
        return $this->hasMany(service_shop::class,'shop_id');
    }

}
