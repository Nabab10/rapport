<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rapports', function (Blueprint $table) {
            // UUID comme clé primaire
            $table->uuid('id')->primary();
            $table->string('original_name');
            $table->string('file_word');
            $table->boolean('statut')->default(1);
            $table->string('download_url_word');
            $table->date('date')->nullable();
            $table->text('description')->nullable();


            $table->uuid('arrondissement_id');
            $table->foreign('arrondissement_id')->references('id')->on('arrondissements')->onDelete('cascade');


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rapports');
    }
};
