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
        Schema::create('parent_etudiant', function (Blueprint $table) {
            $table->unsignedBigInteger('id_parent');
            $table->unsignedBigInteger('id_etudiant');
            $table->foreign('id_parent')->references('id_user')->on('users')->onDelete('cascade');
            $table->foreign('id_etudiant')->references('id_user')->on('users')->onDelete('cascade');
            $table->primary(['id_parent', 'id_etudiant']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parent_etudiant');
    }
};
