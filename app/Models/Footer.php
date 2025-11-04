<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Footer extends Model
{
    protected $fillable = [
        'image',
        'title',
        'description',
        'facebook',
        'whatsapp',
        'twitter',
        'youtube',
        'instagram',
        'phone1',
        'phone2',
        'location',
        'email',
    ];
}
