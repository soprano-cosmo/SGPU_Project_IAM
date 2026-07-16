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
        Schema::create('bulletins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('etudiant_id')->constrained('users')->onDelete('cascade');
            $table->string('niveau_licence', 50);
            $table->tinyInteger('semestre');
            $table->decimal('moyenne_generale', 5, 2)->nullable();
            $table->text('appreciation')->nullable();
            $table->foreignId('generer_par')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('generer_le')->nullable();
            $table->timestamps();

            $table->unique(['etudiant_id', 'niveau_licence', 'semestre']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bulletins');
    }
};
