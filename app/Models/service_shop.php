<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class service_shop extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'service_id',
        'shop_id',
    ];

    public function service(): HasOne
    {
        return $this->hasOne(Services::class,'id','service_id');
    }
    public function shop(): HasOne
    {
        return $this->hasOne(shoping_history::class,'id','shop_id');
    }
}
