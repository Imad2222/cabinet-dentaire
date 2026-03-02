<!-- // database/migrations/xxxx_create_services_table.php -->
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->text('description')->nullable();
            $table->decimal('prix', 10, 2);
            $table->integer('duree_estimee'); // minutes
            $table->string('categorie'); // soin, chirurgie, esthetique, prevention
            $table->string('couleur')->default('#3B82F6'); // pour calendrier
            $table->boolean('actif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('services'); }
};