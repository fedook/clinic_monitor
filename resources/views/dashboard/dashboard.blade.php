<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Doctor;
use App\Models\VisitQueue;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPatients  = Patient::count();
        $totalDoctors   = Doctor::where('is_available', true)->count();
        $totalVisits    = VisitQueue::count();
        $todayVisits    = VisitQueue::whereDate('created_at', today())->count();

        $recentVisits = VisitQueue::with(['appointment'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        $visitsByStatus = VisitQueue::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        return view('dashboard', compact(
            'totalPatients', 'totalDoctors',
            'totalVisits', 'todayVisits',
            'recentVisits', 'visitsByStatus'
        ));
    }
}