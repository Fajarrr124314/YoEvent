<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Participant;
use App\Models\Registration;
use App\Models\Certificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function showLogin()
    {
        if (session('admin_authenticated')) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('user.google.redirect');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('info', 'Anda telah keluar.');
    }

    public function dashboard(Request $request)
    {
        $selectedYear = (int)$request->query('year', date('Y'));

        $totalEvents = Event::count();
        $upcomingEvents = Event::active()->where('status', 'UPCOMING')->count();
        $totalRegistrations = Registration::count();
        $totalCheckedIn = Registration::where('is_checked_in', true)->count();
        $totalCertificates = Certificate::count();
        $pendingPayments = Registration::where('payment_status', 'pending')->count();

        $attendanceRate = $totalRegistrations > 0 
            ? round(($totalCheckedIn / $totalRegistrations) * 100, 1) 
            : 0;

        // Available years for dropdown
        $availableYears = Event::selectRaw('YEAR(event_date) as yr')
            ->distinct()
            ->pluck('yr')
            ->merge(Registration::selectRaw('YEAR(created_at) as yr')->distinct()->pluck('yr'))
            ->push((int)date('Y'))
            ->unique()
            ->filter()
            ->sortDesc()
            ->values();

        // 12 Months in Indonesian
        $monthNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $monthShortNames = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
        ];

        // 1. Jumlah Event tiap bulan di tahun terpilih
        $eventsMonthly = Event::whereYear('event_date', $selectedYear)
            ->selectRaw('MONTH(event_date) as m, COUNT(*) as total_events')
            ->groupBy('m')
            ->get()
            ->keyBy('m');

        // 2. Jumlah Pendaftar & Kehadiran tiap bulan di tahun terpilih (berdasarkan event_date)
        $regsByEventMonth = Registration::whereHas('event', function ($q) use ($selectedYear) {
                $q->whereYear('event_date', $selectedYear);
            })
            ->join('events', 'registrations.event_id', '=', 'events.id')
            ->selectRaw('MONTH(events.event_date) as m, COUNT(registrations.id) as total_regs, SUM(CASE WHEN registrations.is_checked_in = 1 THEN 1 ELSE 0 END) as total_checked_in')
            ->groupBy('m')
            ->get()
            ->keyBy('m');

        $chartLabels = [];
        $chartEventsData = [];
        $chartRegsData = [];
        $chartCheckedInData = [];

        $peakMonthName = '-';
        $peakMonthCount = 0;
        $yearEventsTotal = 0;
        $yearRegsTotal = 0;

        for ($m = 1; $m <= 12; $m++) {
            $chartLabels[] = $monthShortNames[$m];

            $evCount = isset($eventsMonthly[$m]) ? (int)$eventsMonthly[$m]->total_events : 0;
            $chartEventsData[] = $evCount;
            $yearEventsTotal += $evCount;

            $regCount = isset($regsByEventMonth[$m]) ? (int)$regsByEventMonth[$m]->total_regs : 0;
            $chartRegsData[] = $regCount;
            $yearRegsTotal += $regCount;

            $chkCount = isset($regsByEventMonth[$m]) ? (int)$regsByEventMonth[$m]->total_checked_in : 0;
            $chartCheckedInData[] = $chkCount;

            if ($regCount > $peakMonthCount) {
                $peakMonthCount = $regCount;
                $peakMonthName = $monthNames[$m] . " ({$regCount} Peserta)";
            }
        }

        // Kategori Event untuk Donut Chart
        $categoryCounts = Event::whereYear('event_date', $selectedYear)
            ->selectRaw('category, COUNT(*) as count')
            ->groupBy('category')
            ->pluck('count', 'category')
            ->toArray();

        if (empty($categoryCounts)) {
            $categoryCounts = Event::selectRaw('category, COUNT(*) as count')
                ->groupBy('category')
                ->pluck('count', 'category')
                ->toArray();
        }

        $categoryLabels = array_keys($categoryCounts);
        $categoryValues = array_values($categoryCounts);

        $avgParticipantsPerEvent = $yearEventsTotal > 0 ? round($yearRegsTotal / $yearEventsTotal, 1) : 0;

        return view('admin.dashboard', compact(
            'totalEvents',
            'upcomingEvents',
            'totalRegistrations',
            'totalCheckedIn',
            'totalCertificates',
            'pendingPayments',
            'attendanceRate',
            'selectedYear',
            'availableYears',
            'chartLabels',
            'chartEventsData',
            'chartRegsData',
            'chartCheckedInData',
            'categoryLabels',
            'categoryValues',
            'peakMonthName',
            'yearEventsTotal',
            'yearRegsTotal',
            'avgParticipantsPerEvent'
        ));
    }
}

