<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  if (!\App\Services\OperationalDatabaseGuard::allows()) throw new \RuntimeException('Database SJR tidak diizinkan.');
  Schema::create('sjr_clarification_revisions', function(Blueprint $t) {
   $t->id(); $t->unsignedBigInteger('handoff_id'); $t->unsignedInteger('revision');
   $t->text('question')->nullable(); $t->text('answer'); $t->text('before_json'); $t->text('after_json');
   $t->unsignedBigInteger('sent_by'); $t->timestamp('created_at');
   $t->unique(['handoff_id','revision']); $t->foreign('handoff_id')->references('id')->on('sjr_multi_item_handoffs')->restrictOnDelete();
  });
 }
 public function down(): void { Schema::dropIfExists('sjr_clarification_revisions'); }
};
