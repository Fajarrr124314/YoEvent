@extends('layouts.app')

@section('title', 'Verifikasi Sertifikat: ' . $certificate->certificate_number)

@section('content')
<div class="max-w-3xl mx-auto px-4 py-12">

    <!-- Official Certificate Verification Card -->
    <div class="bg-white rounded-lg border-2 border-gray-200 overflow-hidden">

        <!-- Verification Banner Header -->
        <div class="bg-yogya-green text-white p-6 sm:p-8 text-center relative overflow-hidden">
            <div class="w-16 h-16 bg-white text-yogya-green rounded-md flex items-center justify-center mx-auto mb-3 text-3xl ">
                <i class="fa-solid fa-shield-check"></i>
            </div>
            <div class="text-xs font-bold text-green-100">SERTIFIKAT RESMI TERVERIFIKASI</div>
            <h1 class="text-2xl sm:text-3xl font-bold mt-1">Dokumen Asli & Sah</h1>
            <p class="text-xs text-green-100 mt-1">Diterbitkan oleh Manajemen Event Yogya Grand Karawang (Jl. Kertabumi No. 43)</p>
        </div>

        <div class="p-6 sm:p-10 space-y-6">

            <!-- QR Code and Credential Summary -->
            <div class="flex flex-col sm:flex-row items-center gap-6 p-6 bg-gray-50 rounded-lg border border-gray-200">
                <div class="bg-white p-2.5 rounded-md border border-gray-200 shadow-sm flex-shrink-0">
                    {!! $qrCodeSvg !!}
                </div>
                <div class="space-y-1.5 text-center sm:text-left">
                    <div class="text-[10px] font-bold text-gray-400">Nomor Registrasi Sertifikat</div>
                    <div class="font-mono font-bold text-lg text-gray-900">{{ $certificate->certificate_number }}</div>
                    <div class="text-xs text-gray-500 font-mono">Token Verifikasi: {{ $certificate->verify_token }}</div>
                    <div class="pt-1">
                        <span class="inline-flex items-center gap-1 bg-green-100 text-yogya-green text-xs font-bold px-2.5 py-0.5 rounded-md">
                            <i class="fa-solid fa-circle-check"></i> Status: Asli & Terdaftar
                        </span>
                    </div>
                </div>
            </div>

            <!-- Details Table -->
            <div class="border border-gray-200 rounded-lg overflow-hidden divide-y divide-gray-200 text-sm">
                <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-1 bg-white">
                    <span class="text-xs text-gray-500 font-semibold ">Nama Penerima</span>
                    <span class="font-bold text-base text-gray-900">{{ $certificate->participant->name }}</span>
                </div>
                <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-1 bg-gray-50">
                    <span class="text-xs text-gray-500 font-semibold ">Peran / Kategori Penghargaan</span>
                    <span class="font-bold text-yogya-red flex items-center gap-1.5">
                        @if(!empty($certificate->award_title))
                            <i class="fa-solid fa-trophy text-amber-500"></i>
                        @endif
                        <span>{{ $certificate->role }}</span>
                    </span>
                </div>
                <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-1 bg-white">
                    <span class="text-xs text-gray-500 font-semibold ">Kegiatan / Acara</span>
                    <span class="font-bold text-gray-900 text-right">{{ $certificate->event->title }}</span>
                </div>
                <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-1 bg-gray-50">
                    <span class="text-xs text-gray-500 font-semibold ">Penyelenggara</span>
                    <span class="font-bold text-gray-800">Yogya Grand Karawang (Jl. Kertabumi No. 43)</span>
                </div>
                <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-1 bg-white">
                    <span class="text-xs text-gray-500 font-semibold ">Tanggal Penerbitan</span>
                    <span class="font-semibold text-gray-700">{{ $certificate->formatted_issued_at }}</span>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row items-center gap-3 pt-4">
                <a href="{{ route('certificates.download', $certificate->id) }}"
                   class="w-full sm:flex-1 bg-yogya-red hover:bg-yogya-reddark text-white py-3 px-4 rounded-md font-bold text-sm text-center transition-colors flex items-center justify-center gap-2">
                    <i class="fa-solid fa-file-pdf"></i> Unduh Sertifikat Resmi (PDF)
                </a>
                <a href="{{ route('certificates.search') }}"
                   class="w-full sm:w-auto bg-gray-100 hover:bg-gray-200 text-gray-700 py-3 px-5 rounded-md font-bold text-sm text-center transition-colors">
                    Cek Sertifikat Lain
                </a>
            </div>

        </div>

        <div class="p-4 bg-gray-50 border-t border-gray-200 text-center text-[11px] text-gray-400">
            Halaman ini adalah tanda bukti verifikasi keaslian digital dari Yogya Grand Karawang.
        </div>
    </div>
</div>
@endsection

