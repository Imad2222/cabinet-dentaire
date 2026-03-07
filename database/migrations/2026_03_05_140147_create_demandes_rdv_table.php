<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('demandes_rdv', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('prenom');
            $table->string('telephone');
            $table->string('email')->nullable();
            $table->string('service_souhaite')->nullable();
            $table->date('date_souhaitee')->nullable();
            $table->string('dentiste_souhaite')->nullable();
            $table->text('message')->nullable();
            $table->enum('statut', ['nouvelle','traitee','annulee'])->default('nouvelle');
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('demandes_rdv'); }
};