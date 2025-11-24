<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\AuditLog;
use App\Models\NfcTag;
use App\Models\Patient;
use App\Models\User;
use App\Models\Vaccination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class ExportController extends Controller
{
    public function index()
    {
        // Get counts for preview
        $counts = [
            'patients' => Patient::count(),
            'vaccinations' => Vaccination::count(),
            'appointments' => Appointment::count(),
            'nfc_tags' => NfcTag::count(),
            'accounts' => User::count(),
            'audit_logs' => AuditLog::count(),
        ];

        return view('admin.exports.index', compact('counts'));
    }

    public function exportPatients(Request $request)
    {
        $query = Patient::with(['nfcTag']);

        // Apply filters
        if ($request->filled('date_from')) {
            $query->where('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('created_at', '<=', $request->date_to);
        }

        $patients = $query->get();

        $csv = $this->generateCsv($patients, [
            'ID' => 'id',
            'First Name' => 'first_name',
            'Last Name' => 'last_name',
            'Date of Birth' => fn ($p) => $p->date_of_birth?->format('Y-m-d') ?? 'N/A',
            'Gender' => 'gender',
            'Contact Number' => 'contact_number',
            'Email' => 'email',
            'Address' => fn ($p) => trim($p->address_line_1.' '.$p->address_line_2),
            'City' => 'city',
            'Province' => 'province',
            'NFC Tag ID' => fn ($p) => $p->nfcTag?->tag_uid ?? 'N/A',
            'Created At' => fn ($p) => $p->created_at->format('Y-m-d H:i:s'),
        ]);

        return $this->downloadCsv($csv, 'patients_'.now()->format('Y-m-d_His').'.csv');
    }

    public function exportVaccinations(Request $request)
    {
        $query = Vaccination::with(['patient', 'doctor']);

        if ($request->filled('date_from')) {
            $query->where('administered_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('administered_at', '<=', $request->date_to);
        }

        $vaccinations = $query->get();

        $csv = $this->generateCsv($vaccinations, [
            'ID' => 'id',
            'Patient' => fn ($v) => $v->patient->first_name.' '.$v->patient->last_name,
            'Vaccine Name' => 'vaccine_name',
            'Brand' => 'brand',
            'Lot Number' => 'lot_number',
            'Administered At' => fn ($v) => $v->administered_at->format('Y-m-d H:i:s'),
            'Administered By' => fn ($v) => 'Dr. '.$v->doctor->name,
            'Site' => 'site',
            'Next Dose Date' => fn ($v) => $v->next_dose_date?->format('Y-m-d') ?? 'N/A',
        ]);

        return $this->downloadCsv($csv, 'vaccinations_'.now()->format('Y-m-d_His').'.csv');
    }

    public function exportAppointments(Request $request)
    {
        $query = Appointment::with(['patient', 'parent']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('date_from')) {
            $query->where('appointment_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('appointment_date', '<=', $request->date_to);
        }

        $appointments = $query->get();

        $csv = $this->generateCsv($appointments, [
            'ID' => 'id',
            'Patient' => fn ($a) => $a->patient ? $a->patient->first_name.' '.$a->patient->last_name : 'N/A',
            'Parent/Guardian' => fn ($a) => $a->parent?->name ?? 'N/A',
            'Appointment Date' => fn ($a) => $a->appointment_date->format('Y-m-d'),
            'Status' => 'status',
            'Reason' => 'reason',
            'Notes' => 'notes',
            'Created At' => fn ($a) => $a->created_at->format('Y-m-d H:i:s'),
        ]);

        return $this->downloadCsv($csv, 'appointments_'.now()->format('Y-m-d_His').'.csv');
    }

    public function exportNfcTags(Request $request)
    {
        $query = NfcTag::with(['patient']);

        if ($request->filled('status')) {
            if ($request->status === 'assigned') {
                $query->whereNotNull('patient_id');
            } else {
                $query->whereNull('patient_id');
            }
        }

        $tags = $query->get();

        $csv = $this->generateCsv($tags, [
            'ID' => 'id',
            'Tag ID' => 'tag_id',
            'Tag Type' => 'tag_type',
            'Status' => fn ($t) => $t->patient_id ? 'Assigned' : 'Unassigned',
            'Assigned To' => fn ($t) => $t->patient ? $t->patient->first_name.' '.$t->patient->last_name : 'N/A',
            'Created At' => fn ($t) => $t->created_at->format('Y-m-d H:i:s'),
        ]);

        return $this->downloadCsv($csv, 'nfc_tags_'.now()->format('Y-m-d_His').'.csv');
    }

    public function exportAccounts(Request $request)
    {
        $query = User::query();

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->get();

        $csv = $this->generateCsv($users, [
            'ID' => 'id',
            'Name' => 'name',
            'Email' => 'email',
            'Role' => 'role',
            'Email Verified' => fn ($u) => $u->email_verified_at ? 'Yes' : 'No',
            'Created At' => fn ($u) => $u->created_at->format('Y-m-d H:i:s'),
        ]);

        return $this->downloadCsv($csv, 'accounts_'.now()->format('Y-m-d_His').'.csv');
    }

    public function exportAuditLogs(Request $request)
    {
        $query = AuditLog::with(['user']);

        if ($request->filled('date_from')) {
            $query->where('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('created_at', '<=', $request->date_to);
        }
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        $logs = $query->get();

        $csv = $this->generateCsv($logs, [
            'ID' => fn ($l) => $l->id,
            'User' => fn ($l) => $l->user?->name ?? 'System',
            'Action' => fn ($l) => $l->action ?? 'N/A',
            'Model Type' => fn ($l) => $l->model_type ?? 'N/A',
            'Model ID' => fn ($l) => $l->model_id ?? 'N/A',
            'Description' => fn ($l) => $l->description ?? '',
            'IP Address' => fn ($l) => $l->ip_address ?? 'N/A',
            'Created At' => fn ($l) => $l->created_at->format('Y-m-d H:i:s'),
        ]);

        return $this->downloadCsv($csv, 'audit_logs_'.now()->format('Y-m-d_His').'.csv');
    }

    private function generateCsv($data, array $columns): string
    {
        $output = fopen('php://temp', 'r+');

        // Write headers
        fputcsv($output, array_keys($columns));

        // Write data rows
        foreach ($data as $item) {
            $row = [];
            foreach ($columns as $column) {
                if (is_callable($column)) {
                    $row[] = $column($item);
                } else {
                    $row[] = $item->$column ?? '';
                }
            }
            fputcsv($output, $row);
        }

        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);

        return $csv;
    }

    private function downloadCsv(string $csv, string $filename)
    {
        return Response::make($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }
}
