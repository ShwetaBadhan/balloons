<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            // ADD new columns (not modify)
            if (!Schema::hasColumn('posts', 'image')) {
                $table->string('image')->nullable();
            }
            
            if (!Schema::hasColumn('posts', 'publisher')) {
                $table->string('publisher')->nullable(false)->default('Admin');
            }
            
            if (!Schema::hasColumn('posts', 'url')) {
                $table->string('url')->unique()->nullable(false);
            }
            
            // MODIFY existing columns only
            if (Schema::hasColumn('posts', 'title')) {
                $table->string('title')->change();
            }
            
            if (Schema::hasColumn('posts', 'status')) {
                $table->string('status')->default('draft')->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn(['publisher', 'url', 'image']);
        });
    }
};