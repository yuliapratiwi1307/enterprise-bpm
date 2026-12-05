<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sjr_alternative_material_proposals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('finalization_id');
            $table->unsignedInteger('row_number');
            $table->string('alternative_name', 180);
            $table->text('alternative_spec')->nullable();
            $table->string('alternative_unit', 50)->nullable();
            $table->decimal('alternative_quantity', 20, 6)->nullable();
            $table->text('reason');
            $table->string('status', 20)->default('PENDING');
            $table->unsignedBigInteger('proposed_by');
            $table->timestamp('proposed_at');
            $table->unsignedBigInteger('decided_by')->nullable();
            $table->timestamp('decided_at')->nullable();
            $table->text('decision_reason')->nullable();
            $table->timestamps();

            $table->unique(['finalization_id', 'row_number'], 'sjr_alt_material_row_unique');
            $table->foreign('finalization_id', 'sjr_alt_material_final_fk')
                ->references('id')->on('sjr_multi_item_technical_finalizations')->cascadeOnDelete();
            $table->index(['finalization_id', 'status'], 'sjr_alt_material_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sjr_alternative_material_proposals');
    }
};
