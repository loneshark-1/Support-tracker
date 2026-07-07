<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateActivityRequest;
use App\Models\ActivityDefinition;
use App\Models\ActivityLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActivityController extends Controller
{
    /**
     * Display the dashboard with daily activities
     */
    public function index()
    {
        $today = Carbon::today();
        
        $activities = ActivityDefinition::active()->get();
        
        $todayLogs = ActivityLog::with('user', 'activityDefinition')
            ->whereDate('created_at', $today)
            ->orderBy('created_at', 'desc')
            ->get();

        $latestTodayLogs = $todayLogs
            ->unique('activity_definition_id')
            ->keyBy('activity_definition_id');

        $totalActivities = $activities->count();
        $completedToday = $latestTodayLogs->where('status', ActivityLog::STATUS_DONE)->count();
        $pendingToday = $totalActivities - $completedToday;

        $handoverPending = $activities->filter(function ($activity) use ($latestTodayLogs) {
            $lastLog = $latestTodayLogs->get($activity->id);
            return !$lastLog || $lastLog->status === ActivityLog::STATUS_PENDING;
        })->count();

        $myTodayLogs = $todayLogs->where('user_id', Auth::id());
        $myCompletedToday = $myTodayLogs->where('status', ActivityLog::STATUS_DONE)->count();
        $myUpdatesToday = $myTodayLogs->count();

        $categoryCounts = $activities->groupBy(function ($item) {
            return $item->category ?: 'Uncategorized';
        })->map->count();

        return view('dashboard', compact(
            'activities', 
            'todayLogs', 
            'latestTodayLogs',
            'totalActivities', 
            'completedToday', 
            'pendingToday',
            'handoverPending',
            'myCompletedToday',
            'myUpdatesToday',
            'categoryCounts'
        ));
    }

    /**
     * Store activity update (REQ 2 & 3)
     */
    public function update(UpdateActivityRequest $request)
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'activity_definition_id' => $request->activity_id,
            'status' => $request->status,
            'remark' => $request->remark
        ]);

        $today = Carbon::today();
        $todayLogs = ActivityLog::whereDate('created_at', $today)->get();

        $latestTodayLogs = ActivityLog::whereDate('created_at', $today)
            ->latest()
            ->get()
            ->unique('activity_definition_id')
            ->keyBy('activity_definition_id');

        $completedToday = $latestTodayLogs->where('status', ActivityLog::STATUS_DONE)->count();
        $pendingToday = ActivityDefinition::active()->count() - $completedToday;

        $handoverPending = ActivityDefinition::active()->get()->filter(function ($activity) use ($latestTodayLogs) {
            $lastLog = $latestTodayLogs->get($activity->id);
            return !$lastLog || $lastLog->status === ActivityLog::STATUS_PENDING;
        })->count();

        $myUpdatesToday = $todayLogs->where('user_id', Auth::id())->count();

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Activity updated successfully.',
                'activity_id' => $request->activity_id,
                'status' => $request->status,
                'remark' => $request->remark,
                'updated_at' => now()->format('H:i'),
                'updated_by' => Auth::user()->name,
                'totals' => [
                    'completedToday' => $completedToday,
                    'pendingToday' => $pendingToday,
                    'handoverPending' => $handoverPending,
                    'myUpdatesToday' => $myUpdatesToday,
                ],
            ]);
        }

        return redirect()->back()->with('success', 'Activity updated successfully.');
    }

    /**
     * Hand-over view (REQ 4)
     */
    public function handover()
    {
        $today = Carbon::today();
        $activities = ActivityDefinition::active()->get();
        
        $pendingItems = [];
        
        foreach ($activities as $activity) {
            $lastLog = ActivityLog::where('activity_definition_id', $activity->id)
                ->whereDate('created_at', $today)
                ->latest()
                ->first();

            if (!$lastLog || $lastLog->status === 'pending') {
                $pendingItems[] = [
                    'activity' => $activity,
                    'last_update' => $lastLog,
                    'last_updated_by' => $lastLog ? $lastLog->user->name : 'No Update Yet'
                ];
            }
        }

        return view('handover', compact('pendingItems'));
    }

    /**
     * Create new activity definition (Admin)
     */
    public function store(Request $request)
    {
        if (!Auth::user() || !Auth::user()->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:100',
            'recurring' => 'required|in:daily,weekly,monthly,none',
            'is_active' => 'nullable|boolean',
        ]);

        ActivityDefinition::create([
            'name' => $request->name,
            'description' => $request->description,
            'category' => $request->category,
            'recurring' => $request->recurring,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->back()->with('success', 'Activity created successfully.');
    }
}