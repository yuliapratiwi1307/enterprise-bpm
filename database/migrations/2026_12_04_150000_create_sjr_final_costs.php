<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sjr_final_costs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('finalization_id')->unique()
                ->constrained('sjr_multi_item_technical_finalizations')->cascadeOnDelete();
            $table->jsonb('cost_snapshot');
            $table->unsignedBigInteger('approved_by');
            $table->timestamp('approved_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sjr_final_costs');
    }
};
