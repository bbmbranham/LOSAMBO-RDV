<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class rdv_demande extends Model
{
    use HasFactory;
    protected $fillable = ['rdv_id', 'id_croyant', 'statut'];

    public function rdv(){
        return $this->belongsTo(P_rdv::class, 'rdv_id');
    }

    public function croyant(){
        return $this->belongsTo(Utilisateur::class, 'id_croyant');
    }
        public function p_rdv()
    {
        return $this->belongsTo(P_rdv::class, 'rdv_id');
    }

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_croyant');
    }

}
