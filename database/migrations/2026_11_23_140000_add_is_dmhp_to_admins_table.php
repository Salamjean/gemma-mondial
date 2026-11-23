<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Indique si l'administrateur appartient à la DMHP.
     * Un administrateur hors DMHP doit superviser au moins un hôpital (hors DMHP).
     */
    public function up(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            if (!Schema::hasColumn('admins', 'is_dmhp')) {
                $table->boolean('is_dmhp')->default(false)->after('organisation');
            }
        });
    }

    public function down(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            if (Schema::hasColumn('admins', 'is_dmhp')) {
                $table->dropColumn('is_dmhp');
            }
        });
    }
};
