<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('voyages', function (Blueprint $table) {
            $table->engine='InnoDB';
            $table->id();
            $table->foreignId('vehicule_id')->constrained('vehicules')->onDelete('cascade');
            $table->string('region_depart');
            $table->string('region_arrivee');
            $table->dateTime('date_depart');
            $table->dateTime('date_arrivee')->nullable();
            $table->unsignedInteger('places_totales')->default(1);
            $table->unsignedInteger('places_reservees')->default(0);
            $table->enum('statut',['prévu','en_cours','terminé'])->default('prevu');
              
          //  $table->string('statut')->default('prévu'); // prévu, en_cours, terminé
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('voyages');
    }
};
