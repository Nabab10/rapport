<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('arrondissements', function (Blueprint $table) {
            $table->uuid('id')->primary(); 
            $table->string('nom');
            
            $table->uuid('commune_id');          
            $table->foreign('commune_id')          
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
