<?php 
 
namespace App\Http\Controllers; 
 
use Carbon\Carbon; 
use Illuminate\Http\Request; 
 
class StreakDayController extends Controller 
{ 
    /** 
     * GET /api/streak-days 
     * GET /api/streak-days?month=2026-04 
     */ 
    public function index(Request $request) 
    { 
        $query = $request->user()->streakDays(); 
 
        if ($request->filled('month')) { 
            $query->whereYear('date',  Carbon::parse($request->month)->year) 
                  ->whereMonth('date', Carbon::parse($request->month)->month); 
        } 
 
        $days = $query->orderBy('date', 'desc')->get(); 
        return response()->json(['success' => true, 'data' => $days]); 
    } 
 
    /** 
     * POST /api/streak-days 
     * Manually record a streak day for a specific date. 
     * The expense store() endpoint also does this automatically. 
     */ 
    public function store(Request $request) 
    {
         $request->validate(['date' => 'required|date_format:Y-m-d']); 
 
        $day = $request->user()->streakDays()->firstOrCreate([ 
            'date' => $request->date 
        ]); 
 
        return response()->json(['success' => true, 'data' => $day], 201); 
    } 
} 