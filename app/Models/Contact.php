<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = ['type', 'name', 'mobile', 'address', 'email', 'theme', 'format', 'urls', 'ip_address'];

    protected $casts = ['urls' => 'array'];

    public function isApplication(): bool
    {
        return $this->type === 'apply';
    }

    public function getInitialsAttribute(): string
    {
        return mb_strtoupper(mb_substr(trim($this->name), 0, 1));
    }
}
