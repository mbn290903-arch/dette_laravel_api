<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class DetailDette extends Model
{
    protected $fillable = [
        'dette_id',
        'article_id',
        'qte_vente',
        'prix_vente',
    ];

    public function dette() {
        return $this->belongsTo(Dette::class);
    }
    public function article() {
        return $this->belongsTo(Article::class);
    }
}
