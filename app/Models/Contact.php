<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = ['name', 'mobile', 'address', 'email', 'urls', 'ip_address'];

    protected $casts = ['urls' => 'array'];
}
