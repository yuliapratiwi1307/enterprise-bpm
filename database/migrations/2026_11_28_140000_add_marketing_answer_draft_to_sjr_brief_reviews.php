<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  if (!\App\Services\OperationalDatabaseGuard::allows()) throw new \RuntimeException('Database SJR tidak diizinkan.');
  Schema::table('sjr_multi_item_brief_reviews', function (Blueprint $table) { $table->text('marketing_answer_draft')->nullable(); });
 }
 public function down(): void {
  Schema::table('sjr_multi_item_brief_reviews', function (Blueprint $table) { $table->dropColumn('marketing_answer_draft'); });
 }
};
