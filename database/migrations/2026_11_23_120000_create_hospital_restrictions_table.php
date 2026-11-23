<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Droits retirés au compte hôpital par son administrateur.
     * Une ligne = une action interdite dans un module. Sans ligne, tout est autorisé.
     */
    public function up(): void
    {
        if (Schema::hasTable('hospital_restrictions')) {
            return;
        }

        Schema::create('hospital_restrictions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('hospital_id');
            $table->string('module', 50);
            $table->string('action', 20);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->unique(['hospital_id', 'module', 'action']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hospital_restrictions');
    }
};
