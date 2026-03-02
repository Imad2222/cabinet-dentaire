<!-- // database/migrations/xxxx_create_factures_table.php -->
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('factures', function (Blueprint $table) {
            $table->id();
            $table->string('numero')->unique();
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->unsignedBigInteger('rendezvous_id');
            $table->foreign('rendezvous_id')->references('id')->on('rendezvous')->onDelete('cascade');
            $table->decimal('montant_total', 10, 2);
            $table->decimal('montant_paye', 10, 2)->default(0);
            $table->decimal('remise', 5, 2)->default(0);
            $table->decimal('montant_mutuelle', 10, 2)->default(0);
            $table->enum('statut_paiement', ['impaye', 'partiel', 'paye'])->default('impaye');
            $table->enum('mode_paiement', ['especes', 'carte', 'cheque', 'virement'])->nullable();
            $table->date('date_echeance')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('factures'); }
};