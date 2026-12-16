<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'mobile', 'address', 'email', 'urls', 'ip_address'];

    protected $casts = ['urls' => 'array'];

    public function getInitialsAttribute(): string
    {
        return mb_strtoupper(mb_substr(trim($this->name), 0, 1));
    }
}
