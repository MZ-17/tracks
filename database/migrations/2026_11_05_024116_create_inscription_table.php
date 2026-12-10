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
        // Classe d'association : users <-> classe, pour une annee academique
        Schema::create('inscription', function (Blueprint $table) {
            $table->date('date_inscription');
            $table->enum('statut_inscription', ['en cours', 'inactif'])->default('en cours');
            $table->unsignedBigInteger('id_user');
            $table->string('code_classe');
            $table->unsignedBigInteger('id_annee');
            $table->foreign('id_user')->references('id_user')->on('users')->onDelete('cascade');
            $table->foreign('code_classe')->references('code_classe')->on('classe')->onDelete('cascade');
            $table->foreign('id_annee')->references('id_annee')->on('annee_academique')->onDelete('cascade');
            $table->primary(['id_user', 'code_classe', 'id_annee']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inscription');
    }
};
