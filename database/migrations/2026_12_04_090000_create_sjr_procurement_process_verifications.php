<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sjr_procurement_process_verifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('finalization_id');
            $table->unsignedBigInteger('item_id');
            $table->unsignedInteger('process_index');
            $table->string('work_type', 10);
            $table->string('contractor_name', 180);
            $table->decimal('unit_price', 20, 4);
            $table->date('confirmed_on');
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('verified_by');
            $table->timestamp('created_at');
            $table->index(['finalization_id', 'item_id', 'process_index'], 'sjr_ppv_process_idx');
            $table->foreign('finalization_id', 'sjr_ppv_final_fk')
                ->references('id')->on('sjr_multi_item_technical_finalizations')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sjr_procurement_process_verifications');
    }
};
