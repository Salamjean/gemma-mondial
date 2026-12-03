<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('drug_sales')) {
            Schema::table('drug_sales', function (Blueprint $table) {
                if (!Schema::hasColumn('drug_sales', 'patient_name')) {
                    $table->string('patient_name')->nullable()->after('pharmacy_id');
                }
                if (!Schema::hasColumn('drug_sales', 'mode_paiement')) {
                    $table->string('mode_paiement')->nullable()->after('status');
                }
                if (!Schema::hasColumn('drug_sales', 'items')) {
                    $table->json('items')->nullable()->after('mode_paiement');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('drug_sales')) {
            Schema::table('drug_sales', function (Blueprint $table) {
                if (Schema::hasColumn('drug_sales', 'items')) {
                    $table->dropColumn('items');
                }
                if (Schema::hasColumn('drug_sales', 'mode_paiement')) {
                    $table->dropColumn('mode_paiement');
                }
                if (Schema::hasColumn('drug_sales', 'patient_name')) {
                    $table->dropColumn('patient_name');
                }
            });
        }
    }
};
