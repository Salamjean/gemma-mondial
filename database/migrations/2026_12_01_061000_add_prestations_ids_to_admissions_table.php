<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('admissions') && !Schema::hasColumn('admissions', 'prestations_ids')) {
            Schema::table('admissions', function (Blueprint $table) {
                $table->json('prestations_ids')->nullable()->after('prestation_hopital_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('admissions') && Schema::hasColumn('admissions', 'prestations_ids')) {
            Schema::table('admissions', function (Blueprint $table) {
                $table->dropColumn('prestations_ids');
            });
        }
    }
};
