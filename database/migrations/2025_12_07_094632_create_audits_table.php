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
        Schema::create('audits', function (Blueprint $table) {
            $table->id();
            $table->string('entity_type'); // Type de l'entité (Room, Reservation, etc.)
            $table->unsignedBigInteger('entity_id'); // ID de l'entité
            $table->string('action'); // Action effectuée (create, update, delete)
            $table->json('ancien_valeur')->nullable(); // Valeurs avant modification
            $table->json('nouvelle_valeur')->nullable(); // Valeurs après modification
            $table->unsignedBigInteger('user_id'); // ID de l'utilisateur qui a effectué l'action
            $table->timestamp('timestamp');

            // Clé étrangère
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audits');
    }
};
