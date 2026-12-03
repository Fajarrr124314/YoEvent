<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class AdminReportController extends Controller
{
    public function attendance(Request $request)
    {
        $events = Event::where(fn ($q) => $q->whereNull('archived_at')->orWhere('id', $request->query('event_id')))
            ->orderBy('event_date', 'desc')->get();
        $selectedEventId = $request->query('event_id', $events->first()->id ?? null);

        $selectedEvent = null;
        $registrations = collect();
        $stats = [
            'total_registered' => 0,
            'total_checked_in' => 0,
            'total_unpaid' => 0,
            'attendance_rate' => 0,
        ];

        if ($selectedEventId) {
            $selectedEvent = Event::find($selectedEventId);
            if ($selectedEvent) {
                $registrations = Registration::with('participant')
                    ->where('event_id', $selectedEvent->id)
                    ->orderBy('is_checked_in', 'desc')
                    ->orderBy('created_at', 'asc')
                    ->get();

                $stats['total_registered'] = $registrations->count();
                $stats['total_checked_in'] = $registrations->where('is_checked_in', true)->count();
                $stats['total_unpaid'] = $registrations->where('payment_status', 'pending')->count();
                $stats['attendance_rate'] = $stats['total_registered'] > 0
                    ? round(($stats['total_checked_in'] / $stats['total_registered']) * 100, 1)
                    : 0;
            }
        }

        // Check if PDF export requested
        if ($request->query('export') === 'pdf' && $selectedEvent) {
            $logoPath = public_path('logo.png');
            $logoBase64 = '';
            if (file_exists($logoPath)) {
                $logoBase64 = 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath));
            }

            $pdf = Pdf::loadView('admin.reports.attendance_pdf', compact('selectedEvent', 'registrations', 'stats', 'logoBase64'))
                ->setPaper('a4', 'portrait')
                ->setOption(['isRemoteEnabled' => true, 'isHtml5ParserEnabled' => true]);

            $filename = 'Laporan-Kehadiran-' . Str::slug($selectedEvent->title) . '.pdf';
            return $pdf->download($filename);
        }

        return view('admin.reports.attendance', compact('events', 'selectedEvent', 'registrations', 'stats'));
    }
}
