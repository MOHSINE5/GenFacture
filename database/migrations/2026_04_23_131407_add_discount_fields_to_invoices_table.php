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
        Schema::table('invoices', function (Blueprint $table) {
            $table->decimal('remise_pourcentage', 5, 2)->default(0)->after('total_ht');
            $table->decimal('montant_remise', 10, 2)->default(0)->after('remise_pourcentage');
            $table->decimal('total_ht_net', 10, 2)->default(0)->after('montant_remise');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn(['remise_pourcentage', 'montant_remise', 'total_ht_net']);
        });
    }
};
