<?php 
 
namespace App\Http\Controllers; 
 
use Carbon\Carbon; 
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\DB; 
 
class SummaryController extends Controller 
{ 
    /** 
     * GET /api/summary/daily 
     * Returns daily spending totals grouped by date. 
     * 
     * Example response: 
     * [ 
     *   { "date": "2026-04-08", "total": "25500.00", "count": 3 }, 
     *   { "date": "2026-04-07", "total": "18000.00", "count": 2 } 
     * ] 
     */ 
    public function daily(Request $request) 
    { 
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->toDateString()); 
        $endDate   = $request->get('end_date', Carbon::now()->endOfMonth()->toDateString()); 
 
        $dailyTotals = $request->user()->expenses() 
            ->whereBetween('logged_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']) 
            // PostgreSQL DATE() extracts the date part from a timestamp 
            ->selectRaw('DATE(logged_at) as date, SUM(amount) as total, COUNT(*) as count') 
            ->groupBy(DB::raw('DATE(logged_at)')) 
            ->orderBy('date', 'desc') 
            ->get(); 
 
        return response()->json(['success' => true, 'data' => $dailyTotals, 
'period' => ['start' => $startDate, 'end' => $endDate]]); 
    } 
 
    /** 
     * GET /api/summary/category 
     * Returns spending broken down by category with totals and percentages. 
     */ 
    public function categoryBreakdown(Request $request) 
    { 
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->toDateString()); 
        $endDate   = $request->get('end_date', Carbon::now()->endOfMonth()->toDateString()); 
 
        $breakdown = $request->user()->expenses() 
            ->with('category') 
            ->whereBetween('logged_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']) 
            ->selectRaw('category_id, SUM(amount) as total, COUNT(*) as count') 
            ->groupBy('category_id') 
            ->orderByDesc('total') 
            ->get() 
            ->map(function ($row) { 
                return [ 
                    'category_id'   => $row->category_id, 
                    'category_name' => $row->category->name  ?? 'Unknown', 
                    'icon'          => $row->category->icon  ?? '📁', 
                    'color'         => $row->category->color ?? '#9E9E9E', 
                    'total'         => $row->total, 
                    'count'         => $row->count, 
                ]; 
            }); 
 
        $grandTotal = $breakdown->sum('total'); 
        return response()->json(['success' => true, 'data' => $breakdown, 'grand_total' => number_format((float)$grandTotal, 2, '.', '')]); 
    } 
 
    /** 
     * GET /api/summary/streak 
     * Computes current streak, longest streak, and total active days. 
     * 
 * Algorithm explanation: 
     * 1. Fetch all streak day dates ordered newest first. 
     * 2. Walk through dates checking if each pair is exactly 1 day apart. 
     * 3. For current streak: check if the chain includes today or yesterday. 
     */ 
    public function streak(Request $request) 
    { 
        $days = $request->user()->streakDays() 
            ->orderBy('date', 'desc') 
            ->pluck('date') 
            ->map(fn($d) => Carbon::parse($d)); 
 
        if ($days->isEmpty()) { 
            return response()->json(['success' => true, 'data' => ['current_streak' => 0, 'longest_streak' => 0, 'total_days' => 0]]); 
        } 
 
        // ── Compute longest streak ───────────────────────────────── 
        $longest = 0; $streak = 1; $prev = null; 
        foreach ($days as $day) { 
            if ($prev !== null) { 
                if ($prev->diffInDays($day) === 1) { $streak++; } 
                else { $longest = max($longest, $streak); $streak = 1; } 
            } 
            $prev = $day; 
        } 
        $longest = max($longest, $streak); 
 
        // ── Compute current streak ───────────────────────────────── 
        $current    = 0; 
        $today      = Carbon::today()->toDateString(); 
        $yesterday  = Carbon::yesterday()->toDateString(); 
        $mostRecent = $days->first()->toDateString(); 
 
        if ($mostRecent !== $today && $mostRecent !== $yesterday) { 
            $current = 0;  // Streak broken — last activity was 2+ days ago 
        } else { 
            $check = Carbon::parse($mostRecent); 
            foreach ($days as $day) { 
                if ($day->toDateString() === $check->toDateString()) { 
                    $current++; 
                    $check->subDay(); 
                } else { break; } 
            } 
        } 
 
        return response()->json(['success' => true, 'data' => ['current_streak' => $current, 'longest_streak' => $longest, 'total_days' => $days->count()]]); 
} 
}