<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Utilisateur extends Authenticatable
{
    use Notifiable;
    protected $table = 'Utilisateur'; 

    protected $fillable = ['prenom', 'nom','telephone','password'];
    protected $hidden = [
        'password',
    ];
    
    public function rdv(){
        return $this->hasMany(P_rdv::class, 'id_user');
    }
    public function h_rdv(){
        return $this->hasMany(Hist_rdv::class, 'id_user');
    }

    // Ajout de la relation Many-to-Many avec les rôles
    public function role()
    {
        return $this->belongsToMany(Role::class, 'User_role', 'id_user', 'id_role');
    }
    public function pRdv()
{
    return $this->hasMany(P_rdv::class, 'id_user');
}

    
}