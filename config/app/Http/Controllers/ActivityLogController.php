<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = Activity::with('causer')->latest();

    
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('log_name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('causer', function ($causerQuery) use ($search) {
                      $causerQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }


        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->input('date'));
        }

        $perPage = $request->input('per_page', 10);
        $activities = $query->latest()->paginate($perPage)->withQueryString();

        return view('activity_logs.index', compact('activities'));
    }
}
