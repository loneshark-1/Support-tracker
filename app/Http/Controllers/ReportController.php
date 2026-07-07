<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /**
     * View reports with filters (REQ 5)
     */
    public function index(Request $request)
    {
        $from = $request->start_date 
            ? Carbon::parse($request->start_date) 
            : Carbon::now()->subDays(7);
            
        $to = $request->end_date 
            ? Carbon::parse($request->end_date)->endOfDay() 
            : Carbon::now()->endOfDay();

        $logs = ActivityLog::with('user', 'activityDefinition')
            ->whereBetween('created_at', [$from, $to])
            ->orderBy('created_at', 'desc')
            ->get();

        $total = $logs->count();
        $done = $logs->where('status', ActivityLog::STATUS_DONE)->count();
        $pending = $total - $done;
        $completionRate = $total > 0 ? round(($done / $total) * 100, 2) : 0;

        return view('reports', compact('logs', 'from', 'to', 'completionRate', 'total', 'done', 'pending'));
    }

    /**
     * Export to CSV
     */
    public function export(Request $request): StreamedResponse
    {
        $from = Carbon::parse($request->start_date);
        $to = Carbon::parse($request->end_date);

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="activity_report.csv"',
        ];

        $callback = function () use ($from, $to) {
            $file = fopen('php://output', 'w');
            
            // Header Row
            fputcsv($file, ['Date', 'Time', 'User', 'Activity', 'Status', 'Remark']);

            $logs = ActivityLog::with('user', 'activityDefinition')
                ->whereBetween('created_at', [$from, $to])
                ->cursor();

            foreach ($logs as $log) {
                fputcsv($file, [
                    $log->created_at->toDateString(),
                    $log->created_at->toTimeString(),
                    $log->user->name,
                    $log->activityDefinition->name,
                    $log->status,
                    $log->remark
                ]);
            }
            
            fclose($file);
        };

        return new StreamedResponse($callback, 200, $headers);
    }

    /**
     * API Data for Charts
     */
    public function apiData()
    {
        $data = ActivityLog::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as total'),
            DB::raw('SUM(CASE WHEN status = "done" THEN 1 ELSE 0 END) as completed')
        )
        ->groupBy('date')
        ->orderBy('date', 'desc')
        ->limit(30)
        ->get();

        return response()->json($data);
    }
}