<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('communes', function (Blueprint $table) {
            $table->uuid('id')->primary();           // UUID pour l'id de la commune
            $table->string('nom');
            
            $table->uuid('departement_id');         // UUID pour la clé étrangère
            $table->foreign('departement_id')      // définition de la clé étrangère
                  ->references('id')
                  ->on('departements')
                  ->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('communes');
    }
};
