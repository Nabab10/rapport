<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('generals', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('arrondissement_id');
            $table->foreign('arrondissement_id')->references('id')->on('arrondissements')->onDelete('cascade');

            $table->string('commune');
            $table->string('departement');
            $table->string('client');
            $table->string('pays');
            $table->string('type_zone');
            $table->date('date_debut');
            $table->date('date_fin');
            $table->string('heure_debut_matine');
            $table->string('heure_fin_matine');
            $table->string('heure_debut_soiree');
            $table->string('heure_fin_soiree');
            $table->string('objet_campagne');
            $table->string('operateur_concerne');
            $table->date('date_mesures');
            $table->string('tranche_horaire_mesures');
            $table->string('statut')->default('0');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('generals');
    }
};
