<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('todos', function (Blueprint $table) {
            // Pastikan kolom category ada
            if (!Schema::hasColumn('todos', 'category')) {
                $table->string('category')->default('personal')->after('title');
            }

            // Pastikan kolom is_bookmarked ada (untuk backup/fitur tambahan)
            if (!Schema::hasColumn('todos', 'is_bookmarked')) {
                $table->boolean('is_bookmarked')->default(false)->after('category');
            }

            // Pastikan kolom is_completed ada
            if (!Schema::hasColumn('todos', 'is_completed')) {
                $table->boolean('is_completed')->default(false)->after('is_bookmarked');
            }
        });
    }

    public function down(): void
    {
        Schema::table('todos', function (Blueprint $table) {
            $table->dropColumn(['category', 'is_bookmarked']);
        });
    }
};