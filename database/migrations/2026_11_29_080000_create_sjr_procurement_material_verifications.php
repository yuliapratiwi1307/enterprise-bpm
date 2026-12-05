<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('sjr_procurement_material_verifications',function(Blueprint $table){
   $table->id();
   $table->unsignedBigInteger('finalization_id');
   $table->unsignedInteger('row_number');
   $table->unsignedBigInteger('supplier_id');
   $table->string('supplier_name',255);
   $table->decimal('unit_price',20,4);
   $table->decimal('purchase_quantity',20,6);
   $table->string('purchase_unit',255);
   $table->string('availability',20);
   $table->text('notes')->nullable();
   $table->unsignedBigInteger('verified_by');
   $table->timestamps();
   $table->unique(['finalization_id','row_number'],'sjr_pmv_row_unique');
   $table->foreign('finalization_id','sjr_pmv_final_fk')->references('id')->on('sjr_multi_item_technical_finalizations')->cascadeOnDelete();
  });
 }
 public function down(): void { Schema::dropIfExists('sjr_procurement_material_verifications'); }
};
