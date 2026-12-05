<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { if(!\App\Services\OperationalDatabaseGuard::allows())throw new RuntimeException('Database SJR tidak diizinkan.'); Schema::table('sjr_multi_item_technical_finalizations',fn(Blueprint $t)=>$t->unsignedInteger('project_leadtime_days')->nullable()); }
 public function down(): void { if(!\App\Services\OperationalDatabaseGuard::allows())throw new RuntimeException('Database SJR tidak diizinkan.'); Schema::table('sjr_multi_item_technical_finalizations',fn(Blueprint $t)=>$t->dropColumn('project_leadtime_days')); }
};
