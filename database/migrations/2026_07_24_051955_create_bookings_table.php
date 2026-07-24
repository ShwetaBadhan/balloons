<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            
            // User Details
            $table->string('name', 255)->comment('Customer full name');
            $table->string('phone', 20)->comment('Customer 10-digit phone number');
            $table->text('address')->comment('Delivery address in Delhi NCR');
            
            // Booking Details
            $table->date('event_date')->comment('Date of the event/setup');
            $table->string('package', 100)->comment('Selected package: Starter Setup, Premium Setup, Luxury Experience');
            
            // Status Tracking
            $table->string('status', 50)->default('pending')->comment('pending, confirmed, completed, cancelled');
            
            // Optional: Link to authenticated user if they are logged in (nullable for guest bookings)
            // $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            $table->timestamps();
            
            // Indexes for faster querying (e.g., admin dashboard filtering)
            $table->index('phone');
            $table->index('event_date');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};