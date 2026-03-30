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
        Schema::create('diagnostics', function (Blueprint $table) {
        $table->id();
        $table->foreignId('patient_id')->constrained('patients')->onDelete('cascade'); 
        $table->foreignId('medecin_id')->constrained('medecins')->onDelete('cascade'); 
        $table->foreignId('rendezvous_id')->constrained('rendezvous')->onDelete('cascade'); 
        $table->foreignId('maladie_id')->constrained('maladies')->onDelete('cascade'); 
        $table->text('notes')->nullable(); // ملاحظات الطبيب
        $table->timestamps();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diagnostics');
    }
};
