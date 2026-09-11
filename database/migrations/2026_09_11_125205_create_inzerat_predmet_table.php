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
        Schema::create('inzerat_predmet', function (Blueprint $table) {
            $table->foreignId('inzerat_id')->constrained('inzeraty')->cascadeOnDelete();
            $table->foreignId('predmet_id')->constrained('predmety')->cascadeOnDelete();
            $table->primary(['inzerat_id', 'predmet_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inzerat_predmet');
    }
};
