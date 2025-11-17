<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hist_rdv extends Model
{
    use HasFactory;
    protected $fillable = ['id', 'statut', 'id_user','id_rdv'];
    public function user()
    {
        return $this->belongsTo(Utilisateur::class, 'id_user');
    }
    public function rdv()
    {
        return $this->belongsTo(P_rdv::class, 'id_rdv');
    }
}
