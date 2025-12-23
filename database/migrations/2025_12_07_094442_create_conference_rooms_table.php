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
        Schema::create('conference_rooms', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code')->unique();
            $table->string('nom');
            $table->integer('capacite_personnes');
            $table->json('equipements')->nullable(); // Projecteur, micro, etc.
            $table->decimal('surface_m2', 8, 2)->nullable();
            $table->enum('etat', ['libre', 'occupee', 'en_maintenance'])->default('libre');
            $table->decimal('tarif_par_heure_HT', 10, 2);
            $table->decimal('tarif_par_jour_HT', 10, 2);
            $table->json('taxes_applicables')->nullable(); // Stocke les IDs ou les pourcentages des taxes
            $table->json('photos')->nullable(); // Chemins des photos
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conference_rooms');
    }
};
