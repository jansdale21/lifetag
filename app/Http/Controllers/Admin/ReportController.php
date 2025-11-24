<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\InventoryItem;
use App\Models\Patient;
use App\Models\Vaccination;
use App\Models\Visit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        return view('admin.reports.index');
    }

    public function appointmentsData(Request $request): JsonResponse
    {
        $period = $request->input('period', 'month'); // day, week, month, year

        $query = Appointment::query();

        switch ($period) {
            case 'day':
                $query->whereDate('appointment_date', '>=', now()->subDays(30));
                break;
            case 'week':
                $query->whereDate('appointment_date', '>=', now()->subWeeks(12));
                break;
            case 'year':
                $query->whereDate('appointment_date', '>=', now()->subYear());
                break;
            default: // month
                $query->whereDate('appointment_date', '>=', now()->subMonths(6));
                break;
        }

        $appointments = $query->selectRaw('DATE(appointment_date) as date, COUNT(*) as count, status')
            ->groupBy('date', 'status')
            ->orderBy('date')
            ->get();

        return response()->json($appointments);
    }

    public function patientsData(Request $request): JsonResponse
    {
        $stats = [
            'total' => Patient::count(),
            'by_gender' => Patient::selectRaw('gender, COUNT(*) as count')
                ->groupBy('gender')
                ->get(),
            'by_age_group' => Patient::selectRaw('
                CASE 
                    WHEN TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) < 1 THEN "0-1 year"
                    WHEN TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) < 5 THEN "1-5 years"
                    WHEN TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) < 12 THEN "5-12 years"
                    WHEN TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) < 18 THEN "12-18 years"
                    ELSE "18+ years"
                END as age_group,
                COUNT(*) as count
            ')
                ->groupBy('age_group')
                ->get(),
            'registrations_over_time' => Patient::selectRaw('DATE(created_at) as date, COUNT(*) as count')
                ->where('created_at', '>=', now()->subMonths(6))
                ->groupBy('date')
                ->orderBy('date')
                ->get(),
        ];

        return response()->json($stats);
    }

    public function vaccinationsData(Request $request): JsonResponse
    {
        $stats = [
            'total' => Vaccination::count(),
            'by_vaccine' => Vaccination::selectRaw('vaccine_name, COUNT(*) as count')
                ->groupBy('vaccine_name')
                ->orderBy('count', 'desc')
                ->limit(10)
                ->get(),
            'over_time' => Vaccination::selectRaw('DATE(administered_date) as date, COUNT(*) as count')
                ->where('administered_date', '>=', now()->subMonths(6))
                ->groupBy('date')
                ->orderBy('date')
                ->get(),
        ];

        return response()->json($stats);
    }

    public function inventoryData(Request $request): JsonResponse
    {
        $lowStock = InventoryItem::whereColumn('quantity_in_stock', '<=', 'minimum_stock_level')
            ->where('is_active', true)
            ->get(['name', 'quantity_in_stock', 'minimum_stock_level', 'unit']);

        $stats = [
            'total_items' => InventoryItem::where('is_active', true)->count(),
            'low_stock_items' => $lowStock,
            'by_category' => InventoryItem::where('is_active', true)
                ->selectRaw('category, COUNT(*) as count, SUM(quantity_in_stock) as total_quantity')
                ->groupBy('category')
                ->get(),
        ];

        return response()->json($stats);
    }

    public function visitsData(Request $request): JsonResponse
    {
        $stats = [
            'total' => Visit::count(),
            'over_time' => Visit::selectRaw('DATE(visit_date) as date, COUNT(*) as count')
                ->where('visit_date', '>=', now()->subMonths(6))
                ->groupBy('date')
                ->orderBy('date')
                ->get()
                ->map(function ($item) {
                    return [
                        'date' => $item->date,
                        'count' => (int) $item->count
                    ];
                }),
        ];

        return response()->json($stats);
    }

    public function commonComplaintsData(Request $request): JsonResponse
    {
        $period = $request->input('period', '6months');

        // Chief complaints are stored in the 'subjective' field (SOAP format)
        $query = Visit::query();

        switch ($period) {
            case 'month':
                $query->where('visit_date', '>=', now()->subMonth());
                break;
            case '3months':
                $query->where('visit_date', '>=', now()->subMonths(3));
                break;
            case 'year':
                $query->where('visit_date', '>=', now()->subYear());
                break;
            default: // 6months
                $query->where('visit_date', '>=', now()->subMonths(6));
                break;
        }

        // Get complaints from subjective field
        $complaintsCount = [];
        
        $visits = $query->whereNotNull('subjective')
            ->where('subjective', '!=', '')
            ->get();
        
        foreach ($visits as $visit) {
            if ($visit->subjective) {
                $complaint = trim($visit->subjective);
                // If complaint is too long, truncate it for grouping
                if (strlen($complaint) > 100) {
                    $complaint = substr($complaint, 0, 100) . '...';
                }
                if (!isset($complaintsCount[$complaint])) {
                    $complaintsCount[$complaint] = 0;
                }
                $complaintsCount[$complaint]++;
            }
        }

        // Sort by count and get top 20
        arsort($complaintsCount);
        $complaintsCount = array_slice($complaintsCount, 0, 20, true);

        // Format for response
        $complaints = collect($complaintsCount)->map(function ($count, $complaint) {
            return [
                'complaint' => $complaint,
                'count' => $count,
            ];
        })->values();

        return response()->json($complaints);
    }

    public function commonDiagnosesData(Request $request): JsonResponse
    {
        $period = $request->input('period', '6months');

        // Diagnoses are stored in the 'assessment' field (SOAP format) or can be from diagnosisCodes relationship
        $query = Visit::query();

        switch ($period) {
            case 'month':
                $query->where('visit_date', '>=', now()->subMonth());
                break;
            case '3months':
                $query->where('visit_date', '>=', now()->subMonths(3));
                break;
            case 'year':
                $query->where('visit_date', '>=', now()->subYear());
                break;
            default: // 6months
                $query->where('visit_date', '>=', now()->subMonths(6));
                break;
        }

        // Try to get diagnoses from assessment field (most common)
        $diagnosesCount = [];
        
        $visits = $query->whereNotNull('assessment')
            ->where('assessment', '!=', '')
            ->get();
        
        foreach ($visits as $visit) {
            if ($visit->assessment) {
                $diagnosis = trim($visit->assessment);
                if (!isset($diagnosesCount[$diagnosis])) {
                    $diagnosesCount[$diagnosis] = 0;
                }
                $diagnosesCount[$diagnosis]++;
            }
        }

        // Sort by count and get top 20
        arsort($diagnosesCount);
        $diagnosesCount = array_slice($diagnosesCount, 0, 20, true);

        // Format for response
        $diagnoses = collect($diagnosesCount)->map(function ($count, $diagnosis) {
            return [
                'diagnosis' => $diagnosis,
                'count' => $count,
            ];
        })->values();

        return response()->json($diagnoses);
    }
}
