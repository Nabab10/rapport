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
        Schema::create('points_statiques', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nom');
            $table->string('latitude');
            $table->string('longitude');
            $table->string('session_id')->nullable(); // Pour lier temporairement à une session
            $table->uuid('rapport_id')->nullable(); // Pour lier au rapport final
            $table->foreign('rapport_id')->references('id')->on('rapports')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('points_statiques');
    }
};
