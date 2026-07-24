<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'phone',
        'address',
        'event_date',
        'package',
        'status',
        'category_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'event_date' => 'date',
    ];

    /**
     * Get the category (service) that owns the booking.
     * THIS IS THE MISSING METHOD THAT FIXES THE ERROR
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    /**
     * Available package types to prevent invalid data entry.
     */
    public const PACKAGES = [
        'starter' => 'Starter Setup',
        'premium' => 'Premium Setup',
        'luxury' => 'Luxury Experience',
    ];

    /**
     * Available booking statuses.
     */
    public const STATUSES = [
        'pending' => 'Pending',
        'confirmed' => 'Confirmed',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
    ];

    /**
     * Scope a query to only include pending bookings.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope a query to only include upcoming events.
     */
    public function scopeUpcoming($query)
    {
        return $query->where('event_date', '>=', now()->toDateString())
                     ->orderBy('event_date', 'asc');
    }

    /**
     * Get the formatted status badge color (useful for Blade UI).
     */
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending' => '#f59e0b',    // Amber
            'confirmed' => '#3b82f6',  // Blue
            'completed' => '#10b981',  // Green
            'cancelled' => '#ef4444',  // Red
            default => '#64748b',      // Slate
        };
    }
}