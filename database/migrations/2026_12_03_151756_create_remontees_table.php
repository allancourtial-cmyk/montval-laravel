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
        Schema::create('remontees', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('projet_id')->constrained('projets')->restrictOnDelete();
            $table->string('type');
            $table->unsignedInteger('debit');          // personnes par heure
            $table->unsignedInteger('longueur');
            $table->unsignedInteger('denivele');
            $table->decimal('diametre_cable', 6, 2);
            $table->unsignedInteger('nb_pylones');
            $table->decimal('cout_prevu', 12, 2);      // en euros
            $table->decimal('cout_reel', 12, 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('remontees');
    }
};
