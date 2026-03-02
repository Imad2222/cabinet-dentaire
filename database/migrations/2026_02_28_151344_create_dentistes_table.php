<!-- // database/migrations/xxxx_create_dentistes_table.php -->
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('dentistes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('specialite');
            $table->string('telephone_professionnel');
            $table->string('numero_ordre')->unique();
            $table->text('bio')->nullable();
            $table->string('photo')->nullable();
            $table->json('jours_travail'); // ["lundi","mardi",...]
            $table->time('heure_debut')->default('08:00');
            $table->time('heure_fin')->default('18:00');
            $table->integer('duree_consultation')->default(30); // minutes
            $table->boolean('actif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('dentistes'); }
};