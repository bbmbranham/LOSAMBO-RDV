<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class User_role extends Model
{
    use HasFactory;
    protected $fillable = ['id_user','id_role'];
    
    public function users()
    {
        return $this->belongsTo(Utilisateur::class, 'id_user');
    }
    
    public function roles()
    {
        // Correction : Utiliser 'id_role' comme clé étrangère
        return $this->belongsTo(Role::class, 'id_role');
    }
}