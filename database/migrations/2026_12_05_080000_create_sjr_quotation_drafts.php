<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sjr_quotation_drafts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('final_cost_id')->unique()->constrained('sjr_final_costs')->cascadeOnDelete();
            $table->jsonb('pricing');
            $table->unsignedBigInteger('updated_by');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sjr_quotation_drafts');
    }
};
