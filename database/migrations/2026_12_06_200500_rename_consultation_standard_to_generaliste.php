<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('prestation_services') && Schema::hasColumn('prestation_services', 'libelle')) {
            DB::table('prestation_services')
                ->whereRaw('LOWER(TRIM(libelle)) = ?', ['consultation standard'])
                ->update(['libelle' => 'Consultation Généraliste']);
        }

        if (Schema::hasTable('prestation_hospitals') && Schema::hasColumn('prestation_hospitals', 'description')) {
            DB::table('prestation_hospitals')
                ->whereRaw('LOWER(TRIM(description)) = ?', ['consultation standard'])
                ->update(['description' => 'Consultation Généraliste']);
        }
    }

    public function down(): void
    {
        // Aucun retour arrière nécessaire pour ce renommage d'affichage
    }
};
