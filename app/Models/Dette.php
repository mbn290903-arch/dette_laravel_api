<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dette extends Model
{
    protected $fillable = [
        'client_id',
        'montant',
    ];

    public function client(){
        return $this->belongsTo(Client::class);
    }

    public function details(): HasMany{
        return $this->hasMany(DetailDette::class);
    }

    public function paiements() : HasMany{
        return $this->hasMany(Paiement::class);
    }
}
