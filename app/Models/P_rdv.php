<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class P_rdv extends Model
{
    protected $table = 'p_rdv';

    protected $fillable = ['jours','h_debut','h_fin','id_user'];

    public function user()
    {
        return $this->belongsTo(Utilisateur::class, 'id_user');
    }
    
    public function badge(){
        return match($this->statut){
            'confirmé' => 'success',
            'disponible' => 'warning',
            'en_cours' => 'info',
            default => 'secondary'
        };
    }

}

