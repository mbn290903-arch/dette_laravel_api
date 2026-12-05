<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Article extends Model
{
    protected $fillable=[
        'libelle',
        'prix',
        'qteStock',
    ];

    public function detailsDettes(): HasMany {
        return $this->hasMany(DetailDette::class);
    }
}
