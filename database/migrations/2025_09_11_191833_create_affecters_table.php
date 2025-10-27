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
        Schema::create('affecters', function (Blueprint $table) {
            $table->id();
            $table->string('numAffect');
            $table->string('numEmp');
            $table->string('AncienLieu');
            $table->string('NouveauLieu');
            $table->date('dateAffect');
            $table->date('datePriseService');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('affecters');
    }
};
