@extends('layouts.app')

@section('title', 'Cek & Verifikasi E-Sertifikat - Yogya Grand Karawang')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">

    <!-- Header Section -->
    <div class="text-center max-w-xl mx-auto mb-10">
        <div class="inline-flex items-center gap-1.5 bg-green-50 text-yogya-green px-3.5 py-1.5 rounded-md text-xs font-bold mb-3">
            <i class="fa-solid fa-award"></i> Validasi Dokumen Resmi
        </div>
        <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Cek & Unduh E-Sertifikat</h1>
        <p class="text-sm text-gray-500 mt-2">
            Periksa keaslian e-sertifikat kegiatan dan kompetisi yang diterbitkan oleh Yogya Grand Karawang.
        </p>

        <!-- Search Form -->
        <form action="{{ route('certificates.search') }}" method="GET" class="mt-6 flex flex-col sm:flex-row gap-2">
            <div class="relative flex-grow">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text" name="q" value="{{ $query }}" required placeholder="Ketik No. Sertifikat, Nama Lengkap, atau Token..."
                       class="w-full pl-10 pr-4 py-3 bg-white border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-yogya-green shadow-sm">
            </div>
            <button type="submit" class="bg-yogya-green hover:bg-yogya-greendark text-white px-6 py-3 rounded-md font-bold text-sm transition-colors ">
                Cari Sertifikat
            </button>
        </form>
    </div>

    <!-- Results Section -->
    @if($query)
        <div class="space-y-4">
            <div class="flex items-center justify-between text-xs text-gray-500 pb-2 border-b border-gray-200">
                <span>Hasil pencarian untuk: <strong>"{{ $query }}"</strong></span>
                <span>Ditemukan {{ $certificates->count() }} sertifikat</span>
            </div>

            @if($certificates->isEmpty())
                <div class="bg-white rounded-lg border border-gray-200 p-8 text-center">
                    <i class="fa-regular fa-folder-open text-4xl text-gray-300 mb-3"></i>
                    <h3 class="font-bold text-gray-800 text-sm">Tidak Ditemukan Sertifikat</h3>
                    <p class="text-xs text-gray-500 mt-1">Pastikan penulisan nomor sertifikat atau nama sesuai dengan data pendaftaran.</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($certificates as $cert)
                        <div class="bg-white rounded-lg border border-gray-200 p-5 shadow-sm transition-colors flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between text-xs mb-2">
                                    <span class="font-mono font-bold text-gray-500 text-[11px]">{{ $cert->certificate_number }}</span>
                                    <span class="bg-green-100 text-yogya-green font-bold text-[10px] px-2 py-0.5 rounded-md flex items-center gap-1">
                                        <i class="fa-solid fa-circle-check"></i> Terverifikasi
                                    </span>
                                </div>

                                <h3 class="font-bold text-base text-gray-900 mb-1 flex items-center justify-between gap-2">
                                    <span class="truncate">{{ $cert->participant->name }}</span>
                                    @if(!empty($cert->award_title))
                                        <span class="inline-flex items-center gap-1 bg-amber-100 text-amber-900 px-2 py-0.5 rounded text-[10px] font-bold shrink-0">
                                            <i class="fa-solid fa-trophy text-amber-600"></i> {{ $cert->award_title }}
                                        </span>
                                    @endif
                                </h3>
                                <p class="text-xs text-yogya-red font-semibold mb-2">{{ $cert->role }}</p>

                                <div class="text-xs text-gray-600 bg-gray-50 p-3 rounded-md border border-gray-100 mb-4 space-y-1">
                                    <div class="font-bold text-gray-900">{{ $cert->event->title }}</div>
                                    <div class="text-gray-500 text-[11px]">Tanggal Terbit: {{ $cert->formatted_issued_at }}</div>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 pt-2 border-t border-gray-100">
                                <a href="{{ route('certificates.verify', $cert->verify_token) }}"
                                   class="flex-1 text-center bg-gray-100 hover:bg-gray-200 text-gray-800 py-2 rounded-lg text-xs font-bold transition-colors">
                                    <i class="fa-solid fa-shield-check mr-1 text-yogya-green"></i> Verifikasi
                                </a>
                                <a href="{{ route('certificates.download', $cert->id) }}"
                                   class="flex-1 text-center bg-yogya-red hover:bg-yogya-reddark text-white py-2 rounded-lg text-xs font-bold transition-colors ">
                                    <i class="fa-solid fa-download mr-1"></i> Unduh PDF
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @else
        <!-- Placeholder info -->
        <div class="bg-white rounded-lg border border-gray-200 p-8 text-center text-gray-500 text-xs leading-relaxed max-w-lg mx-auto">
            <i class="fa-solid fa-circle-info text-2xl text-gray-700 mb-3"></i>
            <p>E-Sertifikat diterbitkan secara otomatis setelah peserta dinyatakan hadir (check-in) pada kegiatan yang menyertakan fasilitas sertifikat resmi.</p>
        </div>
    @endif

</div>
@endsection

