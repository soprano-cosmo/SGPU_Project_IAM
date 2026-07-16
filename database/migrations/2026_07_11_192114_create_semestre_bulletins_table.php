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
        Schema::create('semestre_bulletins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('etudiant_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('matiere_id')->constrained()->onDelete('cascade');
            $table->string('niveau_licence', 50);
            $table->tinyInteger('semestre');
            $table->decimal('moyenne_interrogations', 5, 2)->nullable();
            $table->decimal('moyenne_devoirs', 5, 2)->nullable();
            $table->decimal('note_generale', 5, 2)->nullable();
            $table->decimal('note_examen_brute', 5, 2)->nullable();
            $table->decimal('note_examen_finale', 5, 2)->nullable();
            $table->boolean('est_cloture')->default(false);
            $table->foreignId('cloture_par')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('cloture_le')->nullable();
            $table->timestamps();

            $table->unique(['etudiant_id', 'matiere_id', 'niveau_licence', 'semestre'], 'bulletin_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('semestre_bulletins');
    }
};
