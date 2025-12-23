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
        Schema::create('service_items', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->text('description')->nullable();
            $table->enum('unite', ['forfait', 'heure', 'jour'])->default('forfait');
            $table->decimal('prix_unit_HT', 10, 2);
            $table->json('taxes_applicables')->nullable(); // Stocke les IDs ou les pourcentages des taxes
            $table->string('category')->nullable(); // Restauration, Spa, Blanchisserie, Transferts, etc.
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_items');
    }
};
