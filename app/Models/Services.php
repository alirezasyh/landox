<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Services extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'title',
        'describe',
    ];

    public function shops(): HasMany
    {
        return $this->hasMany(service_shop::class,'service_id');
    }
}
