<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { if(!\App\Services\OperationalDatabaseGuard::allows())throw new RuntimeException('Database SJR tidak diizinkan.'); Schema::table('sjr_multi_item_technical_drafts',fn(Blueprint $t)=>$t->boolean('no_process_required')->default(false)); }
 public function down(): void { if(!\App\Services\OperationalDatabaseGuard::allows())throw new RuntimeException('Database SJR tidak diizinkan.'); Schema::table('sjr_multi_item_technical_drafts',fn(Blueprint $t)=>$t->dropColumn('no_process_required')); }
};
