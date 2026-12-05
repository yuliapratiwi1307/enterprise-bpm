<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sjr_alternative_material_proposals', function (Blueprint $table) {
            $table->unsignedBigInteger('alternative_supplier_id')->nullable()->after('alternative_quantity');
            $table->string('alternative_supplier_name', 255)->nullable()->after('alternative_supplier_id');
            $table->decimal('alternative_unit_price', 20, 4)->nullable()->after('alternative_supplier_name');
            $table->string('alternative_availability', 20)->nullable()->after('alternative_unit_price');
            $table->unsignedInteger('alternative_leadtime_days')->nullable()->after('alternative_availability');

            $table->foreign('alternative_supplier_id', 'sjr_alt_supplier_fk')
                ->references('id')->on('mm_suppliers')->nullOnDelete();
        });

        // Remove the previous one-row-per-material uniqueness so rejected or
        // approved rows remain historical and a fresh PENDING row may be added.
        Schema::table('sjr_alternative_material_proposals', function (Blueprint $table) {
            $table->dropUnique('sjr_alt_material_row_unique');
        });

        // PostgreSQL partial unique index: at most one PENDING proposal per
        // finalization_id and row_number while decisions remain retained.
        DB::statement('CREATE UNIQUE INDEX sjr_alt_material_pending_unique ON sjr_alternative_material_proposals (finalization_id, row_number) WHERE status = \'PENDING\'');

        Schema::table('sjr_alternative_material_proposals', function (Blueprint $table) {
            $table->index(['finalization_id', 'row_number', 'status'], 'sjr_alt_material_history_idx');
        });
    }

    public function down(): void
    {
        Schema::table('sjr_alternative_material_proposals', function (Blueprint $table) {
            $table->dropIndex('sjr_alt_material_history_idx');
        });
        DB::statement('DROP INDEX IF EXISTS sjr_alt_material_pending_unique');

        Schema::table('sjr_alternative_material_proposals', function (Blueprint $table) {
            $table->dropForeign('sjr_alt_supplier_fk');
        });

        Schema::table('sjr_alternative_material_proposals', function (Blueprint $table) {
            $table->unique(['finalization_id', 'row_number'], 'sjr_alt_material_row_unique');
            $table->dropColumn([
                'alternative_supplier_id',
                'alternative_supplier_name',
                'alternative_unit_price',
                'alternative_availability',
                'alternative_leadtime_days',
            ]);
        });
    }
};
