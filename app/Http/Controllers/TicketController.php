<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class TicketController extends Controller
{
    public function show($reg_code)
    {
        $registration = Registration::with(['event', 'participant'])
            ->where('reg_code', $reg_code)
            ->firstOrFail();

        // Generate QR code SVG string
        $qrCodeSvg = QrCode::size(220)
            ->color(216, 26, 34) // Yogya Red
            ->generate($registration->reg_code);

        return view('tickets.show', compact('registration', 'qrCodeSvg'));
    }
}

