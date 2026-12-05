<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sjr_alternative_material_proposals', function (Blueprint $table) {
            $table->text('alternative_supplier_address')->nullable();
            $table->string('alternative_supplier_contact', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('sjr_alternative_material_proposals', function (Blueprint $table) {
            $table->dropColumn(['alternative_supplier_address', 'alternative_supplier_contact']);
        });
    }
};
