<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('surat_pengaturan')) {
            Schema::table('surat_pengaturan', function (Blueprint $table) {
                if (!Schema::hasColumn('surat_pengaturan', 'ai_provider')) {
                    $table->string('ai_provider', 40)->default('gemini')->after('penutup_pemberitahuan');
                }
                if (!Schema::hasColumn('surat_pengaturan', 'ai_model')) {
                    $table->string('ai_model', 120)->default('gemini-2.5-flash')->after('ai_provider');
                }
                if (!Schema::hasColumn('surat_pengaturan', 'ai_base_url')) {
                    $table->string('ai_base_url', 255)->nullable()->after('ai_model');
                }
                if (!Schema::hasColumn('surat_pengaturan', 'ai_api_key')) {
                    $table->text('ai_api_key')->nullable()->after('ai_base_url');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('surat_pengaturan')) {
            Schema::table('surat_pengaturan', function (Blueprint $table) {
                foreach (['ai_api_key', 'ai_base_url', 'ai_model', 'ai_provider'] as $col) {
                    if (Schema::hasColumn('surat_pengaturan', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
