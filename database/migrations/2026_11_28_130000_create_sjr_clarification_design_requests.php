<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  if (!\App\Services\OperationalDatabaseGuard::allows()) throw new \RuntimeException('Database SJR tidak diizinkan.');
  Schema::create('sjr_clarification_design_requests', function(Blueprint $t) {
   $t->id(); $t->unsignedBigInteger('item_id'); $t->unsignedBigInteger('handoff_id'); $t->unsignedBigInteger('event_id');
   $t->text('production_note'); $t->text('marketing_note'); $t->text('original_brief')->nullable(); $t->date('designer_deadline'); $t->text('before_json'); $t->text('after_json'); $t->timestamp('created_at');
   $t->index(['item_id','event_id']);
   $t->foreign('item_id')->references('id')->on('sjr_job_items')->restrictOnDelete();
   $t->foreign('handoff_id')->references('id')->on('sjr_multi_item_handoffs')->restrictOnDelete();
  });
 }
 public function down(): void { Schema::dropIfExists('sjr_clarification_design_requests'); }
};
