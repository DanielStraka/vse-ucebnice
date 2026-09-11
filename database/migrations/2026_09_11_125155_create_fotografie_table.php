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
        Schema::create('fotografie', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('inzerat_id')->constrained('inzeraty')->cascadeOnDelete();
            $table->string('cesta_k_souboru');
            $table->unsignedTinyInteger('poradi')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fotografie');
    }
};
