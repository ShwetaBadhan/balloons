<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('logo')->nullable();
            $table->text('copyright_text')->nullable();
            $table->string('facebook_url')->nullable();
            $table->string('twitter_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('youtube_url')->nullable();
            $table->string('pinterest_url')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->timestamps();
        });
        
        // Create first settings record
        \App\Models\Setting::create([
            'copyright_text' => '© ' . date('Y') . ' Your Company Name. All rights reserved.',
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};