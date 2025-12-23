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
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code')->unique();
            $table->string('nom');
            $table->string('type'); // simple, double, suite, etc.
            $table->text('description')->nullable();
            $table->integer('capacite_personnes');
            $table->integer('etage');
            $table->string('numero');
            $table->decimal('superficie_m2', 8, 2)->nullable();
            $table->enum('etat', ['libre', 'occupee', 'en_maintenance', 'reserve'])->default('libre');
            $table->enum('statut_nettoyage', ['a_faire', 'termine'])->default('a_faire');
            $table->decimal('prix_nuit_HT', 10, 2);
            $table->decimal('prix_nuit_TTC', 10, 2);
            $table->json('taxes_applicables')->nullable(); // Stocke les IDs ou les pourcentages des taxes
            $table->json('photos')->nullable(); // Chemins des photos
            $table->json('amenities')->nullable(); // Aménités de la chambre
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
