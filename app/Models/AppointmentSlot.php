<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AppointmentSlot extends Model
{
    use HasFactory;

    protected $fillable = [
        'day_of_week',
        'start_time',
        'end_time',
        'max_capacity',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'start_time' => 'datetime:H:i',
            'end_time' => 'datetime:H:i',
            'is_active' => 'boolean',
        ];
    }

    // Relationships
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class, 'appointment_slot_id');
    }

    // Get appointments for specific date
    public function appointmentsForDate(string|Carbon $date): HasMany
    {
        $date = is_string($date) ? Carbon::parse($date) : $date;

        return $this->appointments()
            ->whereDate('appointment_date', $date)
            ->whereIn('status', ['confirmed', 'checked_in', 'in_consultation']);
    }

    // Check if slot has availability for a specific date
    public function hasAvailability(string|Carbon $date): bool
    {
        return $this->getAvailableCapacity($date) > 0;
    }

    // Get number of available slots for a date
    public function getAvailableCapacity(string|Carbon $date): int
    {
        $bookedCount = $this->getBookedCount($date);

        return max(0, $this->max_capacity - $bookedCount);
    }

    // Get booked count for a date (includes both appointments and walk-in visits)
    public function getBookedCount(string|Carbon $date): int
    {
        $date = is_string($date) ? Carbon::parse($date) : $date;

        // Count appointments (excludes completed and cancelled)
        $appointmentCount = $this->appointmentsForDate($date)->count();

        // Count walk-in visits (visits without appointments) in this time slot
        // Only count active visits (checked_in, in_consultation) - exclude completed, cancelled, and soft-deleted
        $walkInCount = Visit::whereNull('appointment_id')
            ->whereDate('visit_date', $date)
            ->whereIn('status', ['checked_in', 'in_consultation'])
            ->whereTime('check_in_time', '>=', $this->start_time->format('H:i:s'))
            ->whereTime('check_in_time', '<', $this->end_time->format('H:i:s'))
            ->whereNull('deleted_at') // Explicitly exclude soft-deleted records
            ->count();

        return $appointmentCount + $walkInCount;
    }

    // Check if this slot is for a specific day
    public function isForDay(string $dayOfWeek): bool
    {
        return strtolower($this->day_of_week) === strtolower($dayOfWeek);
    }

    // Get formatted time range
    public function getTimeRangeAttribute(): string
    {
        return $this->start_time->format('g:i A').' - '.$this->end_time->format('g:i A');
    }

    // Get slots for specific day of week
    public static function forDay(string $dayOfWeek)
    {
        return static::where('day_of_week', strtolower($dayOfWeek))
            ->where('is_active', true)
            ->orderBy('start_time')
            ->get();
    }

    // Get current slot based on time
    public static function getCurrentSlot(): ?self
    {
        $now = now();
        $dayOfWeek = strtolower($now->format('l'));
        $currentTime = $now->format('H:i:s');

        return static::where('day_of_week', $dayOfWeek)
            ->where('is_active', true)
            ->whereTime('start_time', '<=', $currentTime)
            ->whereTime('end_time', '>', $currentTime)
            ->first();
    }
}
