<!-- // database/migrations/xxxx_create_rendezvous_table.php -->
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('rendezvous', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade');
            $table->foreignId('dentiste_id')->constrained('dentistes')->onDelete('cascade');
            $table->foreignId('service_id')->constrained('services')->onDelete('cascade');
            $table->dateTime('date_heure');
            $table->integer('duree')->default(30);
            $table->enum('statut', [
                'en_attente', 'confirme', 'en_cours', 'termine', 'annule', 'absent'
            ])->default('en_attente');
            $table->text('notes')->nullable();
            $table->text('motif_annulation')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('rendezvous'); }
};