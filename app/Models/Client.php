<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    protected $fillable =
    ([
        'nom',
        'adresse',
        'telephone',
        'created_by'
    ]);

    public function user()
    {
        return $this->hasOne(User::class);
    }

    public function dettes(): HasMany
    {
        return $this->hasMany(Dette::class);
    }

    public function createur()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
