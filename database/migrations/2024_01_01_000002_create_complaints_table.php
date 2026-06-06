<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->string('reference_number')->unique();
            $table->foreignId('vehicle_id')->constrained()->onDelete('cascade');
            $table->string('full_name');
            $table->string('passenger_code');
            $table->enum('complaint_type', [
                'Comportement de conducteur',
                'Retard',
                'État de la voiture',
                'Point de ramassage',
                'GPS / Géolocalisation',
            ]);
            $table->date('incident_date');
            $table->time('incident_time');
            $table->text('description');
            $table->enum('status', ['En attente', 'En cours', 'Résolu'])->default('En attente');
            $table->text('internal_note')->nullable();
            $table->timestamp('status_updated_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
