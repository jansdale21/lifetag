<?php

namespace App\Services;

use App\Mail\AppointmentReminderMail;
use App\Mail\ImmediateActionNotificationMail;
use App\Mail\LowStockNotificationMail;
use App\Models\Appointment;
use App\Models\InventoryItem;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    /**
     * Send appointment reminder notification
     */
    public function sendAppointmentReminder(Appointment $appointment): void
    {
        $appointment->load('patient.parents');

        // Create in-app notification for parents
        foreach ($appointment->patient->parents as $parent) {
            Notification::create([
                'user_id' => $parent->id,
                'type' => 'appointment_reminder',
                'title' => 'Upcoming Appointment',
                'message' => "Reminder: {$appointment->patient->full_name} has an appointment on {$appointment->appointment_date->format('M d, Y')} at {$appointment->appointment_time}",
                'data' => [
                    'appointment_id' => $appointment->id,
                    'patient_id' => $appointment->patient_id,
                ],
            ]);

            // Send email
            Mail::to($parent->email)->send(new AppointmentReminderMail($appointment));
        }
    }

    /**
     * Send low stock notification to admins
     */
    public function sendLowStockNotification(Collection $lowStockItems): void
    {
        $admins = User::where('role', 'admin')->get();

        foreach ($admins as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'type' => 'low_stock',
                'title' => 'Low Stock Alert',
                'message' => count($lowStockItems).' item(s) are running low on stock',
                'data' => [
                    'items' => $lowStockItems->pluck('name')->toArray(),
                ],
            ]);

            // Send email
            Mail::to($admin->email)->send(new LowStockNotificationMail($lowStockItems));
        }
    }

    /**
     * Send immediate action notification
     */
    public function sendImmediateActionNotification(User $user, string $title, string $message, array $data = []): void
    {
        Notification::create([
            'user_id' => $user->id,
            'type' => 'immediate_action',
            'title' => $title,
            'message' => $message,
            'data' => $data,
        ]);

        // Send email
        Mail::to($user->email)->send(new ImmediateActionNotificationMail($title, $message, $data));
    }

    /**
     * Check for upcoming appointments and send reminders
     */
    public function checkUpcomingAppointments(): void
    {
        // Get appointments for tomorrow
        $appointments = Appointment::with('patient.parents')
            ->whereDate('appointment_date', now()->addDay())
            ->where('status', 'confirmed')
            ->get();

        foreach ($appointments as $appointment) {
            $this->sendAppointmentReminder($appointment);
        }
    }

    /**
     * Check inventory and send low stock alerts
     */
    public function checkInventoryLevels(): void
    {
        $lowStockItems = InventoryItem::whereRaw('quantity <= minimum_stock')->get();

        if ($lowStockItems->isNotEmpty()) {
            $this->sendLowStockNotification($lowStockItems);
        }
    }

    /**
     * Send notification to all admins
     */
    public function notifyAdmins(string $title, string $message, array $data = []): void
    {
        $admins = User::where('role', 'admin')->get();

        foreach ($admins as $admin) {
            $this->sendImmediateActionNotification($admin, $title, $message, $data);
        }
    }
}
