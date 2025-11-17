<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;
    
    protected $table = 'role'; // <--- très important

    protected $fillable = ['libelle'];
    
    // Relation Many-to-Many avec les utilisateurs via la table pivot user_role
    public function users()
    {
        return $this->belongsToMany(Utilisateur::class, 'User_role', 'id_role', 'id_user');
    }
}