<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('sjr_multi_item_technical_drafts', function (Blueprint $table) {
            $table->text('instructions_html')->nullable();
            $table->json('notes_attachments_json')->nullable();
        });
    }
    public function down(): void {
        Schema::table('sjr_multi_item_technical_drafts', function (Blueprint $table) {
            $table->dropColumn(['instructions_html','notes_attachments_json']);
        });
    }
};
