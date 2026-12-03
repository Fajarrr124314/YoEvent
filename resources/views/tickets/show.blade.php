@extends('layouts.app')

@section('title', 'E-Tiket: ' . $registration->reg_code . ' - Yogya Grand Karawang')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-10">

    <!-- Top Notice -->
    <div class="text-center mb-6">
        <div class="inline-flex items-center gap-1.5 bg-green-100 text-yogya-green px-3 py-1 rounded-md text-xs font-bold mb-2">
            <i class="fa-solid fa-circle-check"></i> Tiket Resmi Terbit
        </div>
        <h1 class="text-2xl font-bold text-gray-900">E-Tiket Masuk Kegiatan</h1>
        <p class="text-xs text-gray-500">Tunjukkan barcode QR ini kepada panitia saat check-in di Yogya Grand Karawang.</p>
    </div>

    <!-- Ticket Pass Card (Boarding Pass Style) -->
    <div class="bg-white rounded-lg border-2 border-gray-200 overflow-hidden print:shadow-none print:border-black">

        <!-- Ticket Header (Solid Red) -->
        <div class="bg-yogya-red text-white p-6 sm:p-7 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img src="{{ asset('logo.png') }}" alt="Yogya Grand Karawang" class="h-9 w-auto bg-white p-1 rounded">
                <img src="{{ asset('event-badge.png') }}" alt="Event" class="h-8 w-auto">
            </div>
            <div class="text-right">
                <div class="text-[10px] font-bold text-red-200">KODE TIKET RESMI</div>
                <div class="font-mono font-bold text-base sm:text-lg ">{{ $registration->reg_code }}</div>
            </div>
        </div>

        <!-- Ticket Status Banner -->
        <div class="px-6 py-2.5 flex items-center justify-between text-xs font-bold border-b border-gray-100
 @if($registration->is_checked_in) bg-green-50 text-yogya-green
 @elseif($registration->payment_status === 'pending') bg-orange-50 text-orange-800
 @elseif($registration->payment_status === 'rejected') bg-red-50 text-yogya-red
 @else bg-gray-100 text-gray-700 @endif">
            <span>Status Tiket:</span>
            <span>
                @if($registration->is_checked_in)
                    <i class="fa-solid fa-check-double mr-1"></i> SUDAH CHECK-IN (HADIR)
                @elseif($registration->payment_status === 'pending')
                    <i class="fa-solid fa-clock mr-1"></i> MENUNGGU VERIFIKASI PEMBAYARAN
                @elseif($registration->payment_status === 'rejected')
                    <i class="fa-solid fa-circle-xmark mr-1"></i> BUKTI PEMBAYARAN DITOLAK
                @else
                    <i class="fa-solid fa-circle-check mr-1"></i> AKTIF & SIAP CHECK-IN
                @endif
            </span>
        </div>

        <!-- Ticket Body -->
        <div class="p-6 sm:p-8 space-y-6">

            <!-- QR Code Section -->
            <div class="flex flex-col items-center justify-center p-6 bg-gray-50 rounded-lg border border-gray-200 text-center">
                <div class="bg-white p-3 rounded-lg shadow-sm border border-gray-100 mb-3">
                    {!! $qrCodeSvg !!}
                </div>
                <div class="font-mono text-sm font-bold text-gray-900 ">
                    {{ $registration->reg_code }}
                </div>
                <p class="text-[11px] text-gray-500 mt-1">Scan oleh panitia di meja registrasi entrance Jl. Kertabumi</p>
            </div>

            <!-- Event & Participant Details Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <!-- Event Info -->
                <div class="bg-gray-50 p-4 rounded-md border border-gray-100 space-y-2">
                    <div class="text-[10px] font-bold text-gray-400">Kegiatan</div>
                    <div class="font-bold text-sm text-gray-900 leading-snug">{{ $registration->event->title }}</div>
                    <div class="text-gray-600 flex items-center gap-1.5 pt-1">
                        <i class="fa-regular fa-calendar text-yogya-red"></i>
                        <span>{{ $registration->event->formatted_date }}</span>
                    </div>
                    <div class="text-gray-600 flex items-center gap-1.5">
                        <i class="fa-regular fa-clock text-yogya-green"></i>
                        <span>{{ $registration->event->start_time }} WIB</span>
                    </div>
                </div>

                <!-- Participant Info -->
                <div class="bg-gray-50 p-4 rounded-md border border-gray-100 space-y-2">
                    <div class="text-[10px] font-bold text-gray-400">Identitas Peserta</div>
                    <div class="font-bold text-sm text-gray-900">{{ $registration->participant->name }}</div>
                    <div class="text-gray-600 flex items-center gap-1.5 pt-1">
                        <i class="fa-solid fa-phone text-gray-400"></i>
                        <span>{{ $registration->participant->phone }}</span>
                    </div>
                    <div class="text-gray-600 flex items-center gap-1.5">
                        <i class="fa-solid fa-envelope text-gray-400"></i>
                        <span class="truncate">{{ $registration->participant->email }}</span>
                    </div>
                    @if($registration->participant->institution)
                        <div class="text-gray-500 text-[11px]">
                            Asal: <strong>{{ $registration->participant->institution }}</strong>
                        </div>
                    @endif
                </div>

                <!-- Location Full Width -->
                <div class="sm:col-span-2 bg-gray-50 p-3.5 rounded-md border border-gray-100 flex items-start gap-2.5">
                    <i class="fa-solid fa-location-dot text-yogya-red text-sm mt-0.5"></i>
                    <div>
                        <div class="font-bold text-gray-900 text-xs">{{ $registration->event->location }}</div>
                        <div class="text-[11px] text-gray-500">Yogya Grand Karawang — Jl. Kertabumi No. 43 Karawang Kulon</div>
                    </div>
                </div>

                <!-- Custom Data Info if any -->
                @if(!empty($registration->custom_data))
                    <div class="sm:col-span-2 bg-gray-50 p-3.5 rounded-md border border-gray-100">
                        <div class="text-[10px] font-bold text-gray-400 mb-1.5">Data Tambahan Pendaftaran:</div>
                        <div class="flex flex-wrap gap-3">
                            @foreach($registration->custom_data as $key => $val)
                                <div class="bg-white px-3 py-1 rounded border border-gray-200 text-xs">
                                    <span class="text-gray-500 capitalize">{{ str_replace('_', ' ', $key) }}:</span>
                                    <span class="font-bold text-gray-900 ml-1">{{ $val }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Action Buttons (Hidden when printing) -->
            <div class="space-y-3 pt-4 border-t border-gray-100 print:hidden">

                <!-- WhatsApp Direct Send Button (Requested Feature) -->
                <a href="{{ $registration->whatsapp_share_url }}" target="_blank"
                   class="w-full bg-yogya-green hover:bg-yogya-greendark text-white py-3.5 px-4 rounded-md font-bold text-sm transition-colors flex items-center justify-center gap-2">
                    <i class="fa-brands fa-whatsapp text-lg"></i>
                    <span>Kirim Tiket ke WhatsApp Saya</span>
                </a>

                <div class="grid grid-cols-2 gap-3">
                    <button onclick="window.print()" class="bg-gray-800 hover:bg-gray-900 text-white py-2.5 px-4 rounded-md font-bold text-xs transition-colors flex items-center justify-center gap-2">
                        <i class="fa-solid fa-print"></i> Cetak E-Tiket
                    </button>
                    <a href="{{ $backUrl ?? route('home') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 py-2.5 px-4 rounded-md font-bold text-xs transition-colors text-center">
                        {{ isset($backUrl) ? 'Kembali ke Tiket Saya' : 'Katalog Event Lain' }}
                    </a>
                </div>
            </div>

        </div>

        <!-- Ticket Footer Strip -->
        <div class="bg-gray-50 p-4 border-t border-gray-200 text-center text-[11px] text-gray-400">
            © {{ date('Y') }} Yogya Grand Karawang • Harap simpan e-tiket ini hingga kegiatan berakhir.
        </div>
    </div>
</div>
@endsection

