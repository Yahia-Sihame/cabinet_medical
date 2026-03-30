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
        Schema::create('maladies', function (Blueprint $table) {
        $table->id();
        $table->string('nom'); // اسم المرض (Grippe, Diabète…)
        $table->foreignId('specialite_id')->constrained('specialites')->onDelete('cascade'); // كل مرض مرتبط بتخصص
        $table->timestamps();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maladies');
    }
};
