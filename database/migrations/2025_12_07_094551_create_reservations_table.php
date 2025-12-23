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
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->unsignedBigInteger('client_id')->nullable();
            $table->unsignedBigInteger('lead_id')->nullable();
            $table->enum('status', ['pending', 'confirmed', 'checked_in', 'checked_out', 'cancelled'])->default('pending');
            $table->date('date_debut');
            $table->date('date_fin');
            $table->json('details_rooms')->nullable(); // Stocke les détails des chambres réservées
            $table->json('details_conference_rooms')->nullable(); // Stocke les détails des salles de conférence
            $table->json('details_services')->nullable(); // Stocke les détails des services additionnels
            $table->json('payments')->nullable(); // Stocke les paiements liés à la réservation
            $table->decimal('total_remise', 10, 2)->default(0);
            $table->decimal('total_tva', 10, 2)->default(0);
            $table->decimal('total_HT', 10, 2)->default(0);
            $table->decimal('total_TTC', 10, 2)->default(0);
            $table->unsignedBigInteger('created_by'); // ID de l'utilisateur qui a créé la réservation
            $table->json('identite_client')->nullable(); // Stocke le numéro de pièce et la photo
            $table->timestamps();

            // Clés étrangères
            $table->foreign('client_id')->references('id')->on('clients')->onDelete('set null');
            $table->foreign('lead_id')->references('id')->on('leads')->onDelete('set null');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
