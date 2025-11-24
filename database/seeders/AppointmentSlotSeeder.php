<?php

namespace Database\Seeders;

use App\Models\AppointmentSlot;
use Illuminate\Database\Seeder;

class AppointmentSlotSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing slots
        AppointmentSlot::query()->delete();

        // Weekday slots (Monday - Friday): 10 AM - 4 PM
        $weekdays = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'];
        $weekdaySlots = [
            ['start' => '10:00', 'end' => '11:00'],
            ['start' => '11:00', 'end' => '12:00'],
            ['start' => '13:00', 'end' => '14:00'], // 1:00 PM - 2:00 PM (lunch break 12-1)
            ['start' => '14:00', 'end' => '15:00'], // 2:00 PM - 3:00 PM
            ['start' => '15:00', 'end' => '16:00'], // 3:00 PM - 4:00 PM
        ];

        foreach ($weekdays as $day) {
            foreach ($weekdaySlots as $slot) {
                AppointmentSlot::create([
                    'day_of_week' => $day,
                    'start_time' => $slot['start'],
                    'end_time' => $slot['end'],
                    'max_capacity' => 10, // 10 patients per hour
                    'is_active' => true,
                ]);
            }
        }

        // Weekend slots (Saturday - Sunday): 1 PM - 4 PM
        $weekends = ['saturday', 'sunday'];
        $weekendSlots = [
            ['start' => '13:00', 'end' => '14:00'], // 1:00 PM - 2:00 PM
            ['start' => '14:00', 'end' => '15:00'], // 2:00 PM - 3:00 PM
            ['start' => '15:00', 'end' => '16:00'], // 3:00 PM - 4:00 PM
        ];

        foreach ($weekends as $day) {
            foreach ($weekendSlots as $slot) {
                AppointmentSlot::create([
                    'day_of_week' => $day,
                    'start_time' => $slot['start'],
                    'end_time' => $slot['end'],
                    'max_capacity' => 10, // 10 patients per hour on weekends too
                    'is_active' => true,
                ]);
            }
        }

        $this->command->info('Created '.AppointmentSlot::count().' appointment slots');
        $this->command->info('Weekdays: 5 slots/day × 5 days = 25 slots');
        $this->command->info('Weekends: 3 slots/day × 2 days = 6 slots');
        $this->command->info('Total: 31 slots with 10 patient capacity each');
    }
}
