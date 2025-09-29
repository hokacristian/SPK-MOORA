<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\User;
use App\Models\Examination;
use App\Models\Donor;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Stats Cards
        $stats = [
            'total_events' => Event::count(),
            'ongoing_events' => Event::where('status', 'ongoing')->count(),
            'completed_events' => Event::where('status', 'completed')->count(),
            'active_petugas' => User::where('role', 'petugas')->where('status', 'active')->count(),
        ];

        // Chart: Donor Trend per Month (last 12 months)
        $donorTrend = Examination::selectRaw('TO_CHAR(examination_date, \'Mon YYYY\') as month, COUNT(*) as count')
            ->where('examination_date', '>=', Carbon::now()->subYear())
            ->groupBy('month')
            ->orderByRaw('MIN(examination_date)')
            ->get();
            
        $donorTrendLabels = $donorTrend->pluck('month');
        $donorTrendData = $donorTrend->pluck('count');

        // Chart: Blood Type Distribution
        $bloodTypeDistribution = Donor::whereNotNull('blood_type')->where('blood_type', '!=', '')
            ->selectRaw('blood_type, COUNT(*) as count')
            ->groupBy('blood_type')
            ->pluck('count', 'blood_type');

        return view('admin.dashboard', compact(
            'stats',
            'donorTrendLabels',
            'donorTrendData',
            'bloodTypeDistribution'
        ));
    }
}
