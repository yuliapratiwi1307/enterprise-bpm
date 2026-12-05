<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sjr_procurement_item_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('finalization_id')->constrained('sjr_multi_item_technical_finalizations')->cascadeOnDelete();
            $table->unsignedBigInteger('item_id');
            $table->jsonb('verification_snapshot');
            $table->unsignedBigInteger('sent_by');
            $table->timestamp('sent_at');
            $table->timestamp('returned_at')->nullable();
        });
        DB::statement('CREATE UNIQUE INDEX sjr_procurement_item_submission_active ON sjr_procurement_item_submissions (finalization_id, item_id) WHERE returned_at IS NULL');
    }

    public function down(): void
    {
        Schema::dropIfExists('sjr_procurement_item_submissions');
    }
};
