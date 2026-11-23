<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Hôpitaux (non DMHP) qu'un administrateur peut superviser.
     */
    public function up(): void
    {
        if (Schema::hasTable('admin_hospital')) {
            return;
        }

        Schema::create('admin_hospital', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('admin_id');
            $table->unsignedBigInteger('hospital_id');
            $table->timestamps();

            $table->unique(['admin_id', 'hospital_id']);
            $table->index('hospital_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_hospital');
    }
};
