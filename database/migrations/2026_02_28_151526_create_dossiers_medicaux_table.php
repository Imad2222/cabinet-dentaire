<!-- // database/migrations/xxxx_create_dossiers_medicaux_table.php -->
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('dossiers_medicaux', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->unsignedBigInteger('rendezvous_id');
            $table->foreign('rendezvous_id')->references('id')->on('rendezvous')->onDelete('cascade');
            $table->foreignId('dentiste_id')->constrained('dentistes')->onDelete('cascade');
            $table->text('diagnostic');
            $table->text('traitement_effectue');
            $table->text('traitement_recommande')->nullable();
            $table->json('dents_traitees')->nullable();
            $table->text('observations')->nullable();
            $table->string('radio_path')->nullable();
            $table->date('prochain_rdv_recommande')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('dossiers_medicaux'); }
};