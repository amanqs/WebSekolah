<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('ebook_categories')) {
            Schema::create('ebook_categories', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->integer('order')->default(0);
                $table->timestamps();
            });
        }

        if (Schema::hasTable('buku_non_teks')) {
            Schema::table('buku_non_teks', function (Blueprint $table) {
                if (!Schema::hasColumn('buku_non_teks', 'category_id')) {
                    $table->foreignId('category_id')->nullable()->after('slug')->constrained('ebook_categories')->nullOnDelete();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('buku_non_teks')) {
            Schema::table('buku_non_teks', function (Blueprint $table) {
                if (Schema::hasColumn('buku_non_teks', 'category_id')) {
                    $table->dropForeign(['category_id']);
                    $table->dropColumn('category_id');
                }
            });
        }

        Schema::dropIfExists('ebook_categories');
    }
};
