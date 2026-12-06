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
                if (!Schema::hasColumn('drug_sales', 'is_assure')) {
                    $table->boolean('is_assure')->default(false)->after('mode_paiement');
                }
                if (!Schema::hasColumn('drug_sales', 'price_normal')) {
                    $table->integer('price_normal')->nullable()->after('price');
                }
                if (!Schema::hasColumn('drug_sales', 'assurance_amount')) {
                    $table->integer('assurance_amount')->default(0)->after('price_normal');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('drug_sales')) {
            Schema::table('drug_sales', function (Blueprint $table) {
                if (Schema::hasColumn('drug_sales', 'assurance_amount')) {
                    $table->dropColumn('assurance_amount');
                }
                if (Schema::hasColumn('drug_sales', 'price_normal')) {
                    $table->dropColumn('price_normal');
                }
                if (Schema::hasColumn('drug_sales', 'is_assure')) {
                    $table->dropColumn('is_assure');
                }
            });
        }
    }
};
