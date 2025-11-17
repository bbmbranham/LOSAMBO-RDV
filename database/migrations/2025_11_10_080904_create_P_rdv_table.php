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
        Schema::create('P_rdv', function (Blueprint $table) {
            $table->id();
            $table->string('jours');
            $table->string('h_debut');
            $table->string('h_fin');
            
            $table->unsignedBigInteger('id_user');
            $table->foreign('id_user')->references('id')->on('Utilisateur')->onDelete('cascade');
            
            // Ajout d'une contrainte d'unicité pour s'assurer qu'un utilisateur n'a qu'une seule plage horaire par jour
            // Si c'est une disponibilité, cela semble logique.
            $table->unique(['id_user', 'jours']);
            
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
        Schema::dropIfExists('P_rdv');
    }
};
