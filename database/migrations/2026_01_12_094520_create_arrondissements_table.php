<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('arrondissements', function (Blueprint $table) {
            $table->uuid('id')->primary();           // UUID pour l'id de l'arrondissement
            $table->string('nom');
            
            $table->uuid('commune_id');             // UUID pour la clé étrangère
            $table->foreign('commune_id')           // définition de la clé étrangère
                  ->references('id')
                  ->on('communes')
                  ->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arrondissements');
    }
};
