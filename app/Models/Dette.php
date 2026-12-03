<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dette extends Model
{
    protected $fillable = [
        'client_id',
        'montant',
    ];

    public function client(){
        return $this->belongsTo(Client::class);
    }
}
