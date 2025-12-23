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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('reservation_id');
            $table->decimal('montant', 10, 2);
            $table->string('devise')->default('EUR');
            $table->enum('mode', ['especes', 'cb', 'transfert', 'cheque'])->default('especes');
            $table->string('reference_transaction')->nullable();
            $table->date('date');
            $table->enum('partiel_ou_total', ['partiel', 'total'])->default('partiel');
            $table->text('commentaire')->nullable();
            $table->unsignedBigInteger('created_by'); // ID de l'utilisateur qui a enregistré le paiement
            $table->timestamps();

            // Clés étrangères
            $table->foreign('reservation_id')->references('id')->on('reservations')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
