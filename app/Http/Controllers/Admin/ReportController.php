<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $events = \App\Models\Event::orderBy('name')->get();
        $petugas = User::where('role', 'petugas')->orderBy('name')->get();
        $reportData = [];
        $reportType = '';

        // Report per Event
        if ($request->filled('event_id')) {
            $reportType = 'event_report';
            $reportData['event_report'] = \App\Models\Event::with('examinations.donor')->find($request->event_id);
        }

        // Report Pendonor Eligible
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $reportType = 'eligible_donors_report';
            $startDate = Carbon::parse($request->start_date)->startOfDay();
            $endDate = Carbon::parse($request->end_date)->endOfDay();
            $reportData['eligible_donors_report'] = \App\Models\Examination::with('donor', 'event')
                ->where('status', 'Layak')
                ->whereBetween('examination_date', [$startDate, $endDate])
                ->get();
            $reportData['dates'] = ['start' => $request->start_date, 'end' => $request->end_date];
        }

        // Report Kinerja Petugas
        if ($request->filled('start_date_kinerja') && $request->filled('end_date_kinerja')) {
            $reportType = 'kinerja_petugas_report';
            $startDate = Carbon::parse($request->start_date_kinerja)->startOfDay();
            $endDate = Carbon::parse($request->end_date_kinerja)->endOfDay();
            $reportData['kinerja_petugas_report'] = User::where('role', 'petugas')
                ->withCount(['examinations' => function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('examination_date', [$startDate, $endDate]);
                }])
                ->get();
            $reportData['dates_kinerja'] = ['start' => $request->start_date_kinerja, 'end' => $request->end_date_kinerja];
        }

        return view('admin.reports.index', compact('events', 'petugas', 'reportData', 'reportType'));
    }

    public function exportEventReport(Request $request)
    {
        // Logic to export report per event (PDF/Excel)
    }

    public function exportEligibleDonors(Request $request)
    {
        // Logic to export eligible donors report
    }

    public function exportPetugasPerformance(Request $request)
    {
        // Logic to export petugas performance report
    }
}
