<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Groups extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'title',
        'describe',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(Group_user::class,'group_id');
    }
}
