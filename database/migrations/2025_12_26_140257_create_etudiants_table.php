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
        Schema::create('etudiants', function (Blueprint $table) {
            $table->string('NumCINEtu') -> primary();
            $table->integer('codeForm');
            $table->foreign('codeForm')->references("codeForm")->on("formations");
            $table->string('nomEtu');
            $table->string('prenomEtu');
            $table->string('adresseEtu');
            $table->string('villeEtu');
            $table->string('niveauEtu');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('etudiants');
    }
};
