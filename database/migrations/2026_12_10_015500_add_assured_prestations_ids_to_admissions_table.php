<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('admissions') && !Schema::hasColumn('admissions', 'assured_prestations_ids')) {
            Schema::table('admissions', function (Blueprint $table) {
                $table->json('assured_prestations_ids')->nullable()->after('prestations_ids');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('admissions') && Schema::hasColumn('admissions', 'assured_prestations_ids')) {
            Schema::table('admissions', function (Blueprint $table) {
                $table->dropColumn('assured_prestations_ids');
            });
        }
    }
};
