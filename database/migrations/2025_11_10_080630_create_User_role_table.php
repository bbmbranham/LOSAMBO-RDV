<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // CORRECTION CRITIQUE : Renommage de 'user_rdv' à 'user_role' et ajout de 'id_role'
        Schema::create('User_role', function (Blueprint $table) {
            $table->id();
            
            // Clé étrangère vers la table 'users'
            $table->unsignedBigInteger('id_user');
            $table->foreign('id_user')->references('id')->on('Utilisateur')->onDelete('cascade');
            
            // Clé étrangère vers la table 'roles' (MANQUANTE dans la version originale)
            $table->unsignedBigInteger('id_role');
            $table->foreign('id_role')->references('id')->on('Role')->onDelete('cascade');
            
            // Ajout d'une contrainte d'unicité pour éviter les doublons (un utilisateur ne peut avoir le même rôle qu'une seule fois)
            $table->unique(['id_user', 'id_role']);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Assurer la suppression de la table corrigée
        Schema::dropIfExists('User_role');
    }
};
