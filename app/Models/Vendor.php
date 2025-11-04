<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'password', 'address', 'status',
    ];

    protected $hidden = [
        'password'
    ];

}
