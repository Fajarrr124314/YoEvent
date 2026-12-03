@extends('layouts.app')

@section('title', 'Tiket Saya - Yogya Grand Karawang')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 py-10">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Tiket Saya</h1>
        <p class="text-sm text-gray-600 mt-1">Masuk sebagai <strong>{{ auth()->user()->email }}</strong>. Tunjukkan QR tiket ke panitia saat check-in. Sertifikat muncul di sini setelah diterbitkan panitia.</p>
    </div>

    @if($registrations->isEmpty())
        <div class="bg-white border border-gray-200 rounded-lg p-8 text-center">
            <p class="font-semibold text-gray-900">Belum ada event yang kamu ikuti.</p>
            <p class="text-sm text-gray-600 mt-1">Tiket akan muncul di sini jika email akun Google ini sama dengan email yang dipakai saat mendaftar.</p>
            <a href="{{ route('home') }}" class="inline-block mt-5 bg-yogya-red hover:bg-yogya-reddark text-white px-5 py-2.5 rounded-md text-sm font-semibold transition-colors">
                Lihat Katalog Event
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($registrations as $reg)
                @php
                    $isArchived = !empty($reg->event->archived_at);

                    if ($isArchived) {
                        $statusLabel = 'Acara selesai';
                        $statusClass = 'bg-gray-100 text-gray-700';
                    } elseif ($reg->is_checked_in) {
                        $statusLabel = 'Sudah check-in';
                        $statusClass = 'bg-green-100 text-green-800';
                    } elseif ($reg->payment_status === 'pending') {
                        $statusLabel = 'Menunggu verifikasi';
                        $statusClass = 'bg-orange-100 text-orange-800';
                    } elseif ($reg->payment_status === 'rejected') {
                        $statusLabel = 'Pembayaran ditolak';
                        $statusClass = 'bg-red-100 text-red-800';
                    } else {
                        $statusLabel = 'Aktif';
                        $statusClass = 'bg-yellow-100 text-gray-900';
                    }

                    $cert = $certificates[$reg->event_id . '-' . $reg->participant_id] ?? null;
                    $certReady = $cert && $reg->event->certificate_ready;
                @endphp

                <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
                    <div class="p-5 flex flex-col sm:flex-row sm:items-center gap-4">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="font-mono text-xs font-bold text-yogya-red">{{ $reg->reg_code }}</span>
                                @if(!empty($reg->award_title))
                                    <span class="inline-flex items-center gap-1 bg-amber-100 text-amber-900 border border-amber-300 px-2 py-0.5 rounded text-[10px] font-bold">
                                        <i class="fa-solid fa-trophy text-amber-600"></i> {{ $reg->award_title }}
                                    </span>
                                @endif
                            </div>
                            <h2 class="font-bold text-gray-900 text-lg truncate">{{ $reg->event->title }}</h2>
                            <div class="text-sm text-gray-600 mt-1">
                                <i class="fa-regular fa-calendar text-yogya-red mr-1"></i>{{ $reg->event->formatted_date }}
                                <span class="mx-1">·</span>
                                <i class="fa-regular fa-clock text-yogya-green mr-1"></i>{{ $reg->event->start_time }} WIB
                            </div>
                            <div class="text-sm text-gray-600">
                                <i class="fa-solid fa-location-dot text-yogya-orange mr-1"></i>{{ $reg->event->location }}
                            </div>
                        </div>

                        <div class="flex sm:flex-col items-center sm:items-end gap-3">
                            <span class="inline-flex px-2.5 py-1 rounded-md text-xs font-semibold {{ $statusClass }}">{{ $statusLabel }}</span>
                            @unless($isArchived)
                                <a href="{{ route('user.ticket', $reg->reg_code) }}" class="inline-flex items-center gap-2 bg-yogya-green hover:bg-yogya-greendark text-white px-4 py-2 rounded-md text-sm font-semibold transition-colors">
                                    <i class="fa-solid fa-qrcode"></i> Tampilkan QR
                                </a>
                            @endunless
                        </div>
                    </div>

                    @if($certReady)
                        <div class="px-5 py-3 border-t border-yellow-200 bg-yellow-50 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="text-sm text-gray-900">
                                <i class="fa-solid fa-award text-yogya-orange mr-1"></i>
                                <span class="font-semibold">Sertifikat sudah terbit</span>
                                <span class="font-mono text-xs text-gray-600 ml-1">{{ $cert->certificate_number }}</span>
                            </div>
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ $cert->download_url }}" class="inline-flex items-center gap-2 bg-yogya-red hover:bg-yogya-reddark text-white px-3 py-2 rounded-md text-xs font-semibold transition-colors">
                                    <i class="fa-solid fa-download"></i> Unduh PDF
                                </a>
                                <a href="{{ $cert->whatsapp_forward_url }}" target="_blank" class="inline-flex items-center gap-2 bg-white hover:bg-gray-50 border border-gray-300 text-gray-800 px-3 py-2 rounded-md text-xs font-semibold transition-colors">
                                    <i class="fa-brands fa-whatsapp text-yogya-green"></i> Bagikan ke WhatsApp
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    @if(isset($otherCertificates) && $otherCertificates->isNotEmpty())
        <div class="mt-8">
            <h2 class="text-lg font-bold text-gray-900">Sertifikat lainnya</h2>
            <p class="text-sm text-gray-600 mt-1 mb-3">Sertifikat dari acara sebelumnya yang masih berlaku.</p>
            <div class="space-y-3">
                @foreach($otherCertificates as $oc)
                    <div class="bg-white border border-gray-200 rounded-lg p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="font-semibold text-gray-900 truncate flex items-center gap-2">
                                <span><i class="fa-solid fa-award text-yogya-orange mr-1"></i>{{ $oc->event->title }}</span>
                                @if(!empty($oc->award_title))
                                    <span class="inline-flex items-center gap-1 bg-amber-100 text-amber-900 border border-amber-300 px-2 py-0.5 rounded text-[10px] font-bold">
                                        <i class="fa-solid fa-trophy text-amber-600"></i> {{ $oc->award_title }}
                                    </span>
                                @endif
                            </div>
                            <div class="font-mono text-xs text-gray-600">{{ $oc->certificate_number }}</div>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <a href="{{ $oc->download_url }}" class="inline-flex items-center gap-2 bg-yogya-red hover:bg-yogya-reddark text-white px-3 py-2 rounded-md text-xs font-semibold transition-colors">
                                <i class="fa-solid fa-download"></i> Unduh PDF
                            </a>
                            <a href="{{ $oc->whatsapp_forward_url }}" target="_blank" class="inline-flex items-center gap-2 bg-white hover:bg-gray-50 border border-gray-300 text-gray-800 px-3 py-2 rounded-md text-xs font-semibold transition-colors">
                                <i class="fa-brands fa-whatsapp text-yogya-green"></i> Bagikan ke WhatsApp
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection
