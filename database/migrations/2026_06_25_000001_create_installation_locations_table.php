<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('installation_locations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('installation_id')->unique()->constrained('installations')->cascadeOnDelete();
            $table->string('adresse_site')->nullable();
            $table->string('ville')->nullable();
            $table->string('pays')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('google_place_id')->nullable();
            $table->enum('geo_precision', ['exacte', 'approximative', 'a_verifier'])->default('a_verifier');
            $table->enum('mode_saisie', ['manuelle', 'openstreetmap', 'import'])->default('manuelle');
            $table->string('contact_site')->nullable();
            $table->text('notes_acces')->nullable();
            $table->timestamp('last_geocoded_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('installation_locations');
    }
};
