<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            // Drop the old columns that are no longer needed
            if (Schema::hasColumn('posts', 'slug')) {
                $table->dropColumn('slug');
            }
            
            if (Schema::hasColumn('posts', 'excerpt')) {
                $table->dropColumn('excerpt');
            }
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->string('slug')->nullable();
            $table->text('excerpt')->nullable();
        });
    }
};