<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UnavailableDate extends Model
{
    protected $fillable = [
        'unavailable_date',
        'start_time',
        'end_time',
        'reason',
        'type',
        'created_by',
    ];

    protected $casts = [
        'unavailable_date' => 'date',
    ];

    /**
     * Get the user who created this unavailable date
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Check if a specific time slot is unavailable
     */
    public function isTimeUnavailable(string $time): bool
    {
        if ($this->type === 'full_day') {
            return true;
        }

        return $time >= $this->start_time && $time <= $this->end_time;
    }
}
