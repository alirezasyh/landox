<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class sms_marketing_history extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'title',
        'text',
        'count',
        'return_count',
        'sms',
        'sms_text',
        'shop_list',
        'rec_list',
    ];
}
