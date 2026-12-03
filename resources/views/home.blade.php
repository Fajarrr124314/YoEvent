@extends('layouts.app')

@section('title', 'Katalog Event & Pendaftaran - Yogya Grand Karawang')

@section('content')
<!-- Hero Section -->
<section class="relative bg-white border-b border-gray-200 py-10 md:py-14 overflow-hidden">
    <!-- Latar gambar event (opacity rendah agar teks tetap terbaca) -->
    @php $heroBg = asset('images/dummy/hero-collage.svg'); @endphp
    <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
        <div class="absolute inset-0 bg-cover bg-center opacity-20" style="background-image: url('{{ $heroBg }}');"></div>
        <div class="absolute inset-0 bg-white/50"></div>
    </div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2 bg-red-50 text-yogya-red border border-red-200 px-3.5 py-1.5 rounded-md text-xs font-bold mb-4">
                <i class="fa-solid fa-bullhorn"></i> Event & Komunitas Resmi
            </div>
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold text-gray-900 tracking-tight leading-tight mb-4">
                Temukan Keseruan & Pendaftaran Event di <span class="text-yogya-red">Yogya Grand Karawang</span>
            </h1>
            <p class="text-base sm:text-lg text-gray-600 leading-relaxed mb-6">
                Ikuti aneka kegiatan olahraga keluarga, kompetisi kreatif anak, festival kuliner FoodLife, dan event komunitas di <strong>Yogya Grand Karawang</strong>.
            </p>

            <!-- Search & Filter Bar -->
            <form action="{{ route('home') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                <input type="hidden" name="category" value="{{ $category }}">
                <div class="relative flex-grow">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama event, lomba, atau kegiatan..." class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-yogya-red focus:border-transparent">
                </div>
                <select name="status" class="py-3 px-4 bg-gray-50 border border-gray-300 rounded-md text-sm font-medium focus:outline-none focus:ring-2 focus:ring-yogya-red">
                    <option value="ALL" {{ $status === 'ALL' ? 'selected' : '' }}>Semua Status</option>
                    <option value="UPCOMING" {{ $status === 'UPCOMING' ? 'selected' : '' }}>Akan Datang (Buka)</option>
                    <option value="ONGOING" {{ $status === 'ONGOING' ? 'selected' : '' }}>Sedang Berlangsung</option>
                    <option value="COMPLETED" {{ $status === 'COMPLETED' ? 'selected' : '' }}>Telah Selesai</option>
                </select>
                <button type="submit" class="bg-yogya-red hover:bg-yogya-reddark text-white px-6 py-3 rounded-md font-bold text-sm transition-colors ">
                    Cari Event
                </button>
            </form>
        </div>
    </div>
</section>

<!-- Category Pills Navigation (Sticky under Header) -->
<div class="bg-gray-100 border-b border-gray-200 py-3 sticky top-[69px] md:top-[110px] z-30 shadow-sm transition-all">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-2 overflow-x-auto pb-1 scrollbar-none text-sm">
            @foreach($categories as $cat)
                <a href="{{ route('home', ['category' => $cat, 'status' => $status, 'q' => $search]) }}"
                   class="whitespace-nowrap px-4 py-2 rounded-md font-bold text-xs transition-colors {{ $category === $cat ? 'bg-yogya-red text-white ' : 'bg-white text-gray-700 hover:bg-gray-200 border border-gray-200' }}">
                    {{ $cat }}
                </a>
            @endforeach
        </div>
    </div>
</div>

<!-- Event Catalog Grid -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Daftar Kegiatan & Event</h2>
            <p class="text-sm text-gray-500">Menampilkan {{ $events->count() }} event terdaftar</p>
        </div>
        @if($category !== 'Semua' || $search || $status !== 'ALL')
            <a href="{{ route('home') }}" class="text-xs font-bold text-yogya-red hover:underline flex items-center gap-1">
                <i class="fa-solid fa-arrow-rotate-left"></i> Reset Filter
            </a>
        @endif
    </div>

    @if($events->isEmpty())
        <div class="bg-white border border-gray-200 rounded-lg p-12 text-center max-w-xl mx-auto my-8">
            <div class="w-16 h-16 bg-red-50 text-yogya-red rounded-md flex items-center justify-center mx-auto mb-4 text-2xl">
                <i class="fa-regular fa-calendar-xmark"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-900 mb-1">Event Tidak Ditemukan</h3>
            <p class="text-sm text-gray-500 mb-6">Tidak ada event yang sesuai dengan pencarian atau filter yang dipilih.</p>
            <a href="{{ route('home') }}" class="inline-block bg-yogya-red text-white px-5 py-2.5 rounded-md text-xs font-bold">
                Kembali ke Semua Event
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($events as $event)
                <div class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm transition-colors flex flex-col">
                    <!-- Banner Image Container -->
                    <div class="relative h-48 bg-gray-100 overflow-hidden">
                        <img src="{{ $event->banner_src }}" alt="{{ $event->title }}" class="w-full h-full object-cover">
                        <!-- Category Badge -->
                        <div class="absolute top-3 left-3 bg-gray-900 text-white text-[11px] font-bold px-2.5 py-1 rounded-md ">
                            {{ $event->category }}
                        </div>
                        <!-- Status Badge -->
                        <div class="absolute top-3 right-3 text-[11px] font-bold px-2.5 py-1 rounded-md shadow-sm
 @if($event->status === 'COMPLETED') bg-gray-700 text-white
 @elseif($event->available_quota <= 0) bg-yogya-red text-white
 @elseif($event->registration_state === 'UPCOMING_OPEN') bg-yogya-orange text-white
 @elseif($event->registration_state === 'CLOSED') bg-gray-600 text-white
 @elseif($event->status === 'ONGOING') bg-gray-700 text-white
 @else bg-yogya-green text-white @endif">
                            @if($event->status === 'COMPLETED') Selesai
                            @elseif($event->available_quota <= 0) Kuota Penuh
                            @elseif($event->registration_state === 'UPCOMING_OPEN') Segera Dibuka
                            @elseif($event->registration_state === 'CLOSED') Pendaftaran Tutup
                            @elseif($event->status === 'ONGOING') Berlangsung
                            @else Buka Pendaftaran @endif
                        </div>

                        <!-- Countdown Banner Ribbon (Over Banner) -->
                        @if($event->countdown_target)
                            <div class="absolute bottom-0 inset-x-0 px-3 py-1.5 bg-gray-900 text-white text-[11px] font-mono flex items-center justify-between border-t border-gray-200"
                                 data-countdown="{{ $event->countdown_target['datetime'] }}"
                                 data-countdown-type="{{ $event->countdown_target['type'] }}"
                                 title="{{ $event->countdown_target['label'] }}: {{ $event->countdown_target['formatted'] }}">
                                <span class="font-sans text-[10px] font-bold flex items-center gap-1.5 {{ $event->countdown_target['type'] === 'opens' ? 'text-yogya-yellow' : 'text-yogya-orange' }}">
                                    <i class="fa-solid fa-stopwatch {{ $event->countdown_target['type'] === 'opens' ? 'text-yogya-yellow' : 'text-yogya-orange ' }}"></i>
                                    {{ $event->countdown_target['type'] === 'opens' ? 'Buka Dlm:' : 'Tutup Dlm:' }}
                                </span>
                                <span class="font-bold countdown-text text-white">Menghitung...</span>
                            </div>
                        @endif
                    </div>

                    <!-- Card Body -->
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <!-- Date & Location -->
                            <div class="flex items-center gap-4 text-xs text-gray-500 mb-2">
                                <span class="flex items-center gap-1 font-medium text-gray-700">
                                    <i class="fa-regular fa-calendar text-yogya-red"></i>
                                    {{ $event->formatted_date }}
                                </span>
                                <span class="flex items-center gap-1">
                                    <i class="fa-regular fa-clock text-gray-400"></i>
                                    {{ $event->start_time }}
                                </span>
                            </div>

                            <h3 class="text-lg font-bold text-gray-900 leading-snug mb-2 hover:text-yogya-red transition-colors">
                                <a href="{{ route('events.show', $event->slug) }}">{{ $event->title }}</a>
                            </h3>

                            <p class="text-xs text-gray-600 line-clamp-2 mb-4 leading-relaxed">
                                {{ $event->short_desc ?? Str::limit(strip_tags($event->description), 100) }}
                            </p>

                            <!-- Location Detail -->
                            <div class="flex items-start gap-1.5 text-xs text-gray-500 mb-4 bg-gray-50 p-2.5 rounded-lg border border-gray-100">
                                <i class="fa-solid fa-location-dot text-yogya-red mt-0.5"></i>
                                <span class="line-clamp-1 font-medium">{{ $event->location }}</span>
                            </div>
                        </div>

                        <!-- Card Footer -->
                        <div class="pt-4 border-t border-gray-100">
                            <!-- Quota & Price -->
                            <div class="flex items-center justify-between mb-3 text-xs">
                                <div>
                                    <span class="text-gray-400">Biaya:</span>
                                    <span class="font-bold text-sm {{ $event->is_paid ? 'text-gray-900' : 'text-yogya-green' }}">
                                        {{ $event->formatted_price }}
                                    </span>
                                </div>
                                <div class="text-right">
                                    <span class="text-gray-400">Sisa Kuota:</span>
                                    <span class="font-bold {{ $event->available_quota <= 10 ? 'text-yogya-red' : 'text-gray-700' }}">
                                        {{ $event->available_quota }} / {{ $event->quota }}
                                    </span>
                                </div>
                            </div>

                            <!-- CTA Button -->
                            <a href="{{ route('events.show', $event->slug) }}"
                               class="w-full text-center block {{ $event->is_registration_open ? 'bg-yogya-red hover:bg-yogya-reddark text-white ' : 'bg-gray-100 hover:bg-gray-200 text-gray-700' }} py-2.5 rounded-md font-bold text-xs transition-colors">
                                @if($event->status === 'COMPLETED')
                                    Lihat Dokumentasi / Sertifikat
                                @elseif($event->available_quota <= 0)
                                    Kuota Penuh (Lihat Detail)
                                @elseif($event->registration_state === 'UPCOMING_OPEN')
                                    Segera Dibuka (Lihat Jadwal)
                                @elseif($event->registration_state === 'CLOSED')
                                    Pendaftaran Ditutup
                                @else
                                    Daftar Sekarang
                                @endif
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</section>

<!-- Partnership CTA Banner -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
    <div class="bg-yogya-red text-white rounded-lg p-6 sm:p-10 relative flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="space-y-2 max-w-xl text-center md:text-left">
            <div class="inline-flex items-center gap-1.5 bg-yogya-reddark text-white px-3 py-1 rounded-md text-xs font-bold ">
                <i class="fa-solid fa-handshake"></i> Buka Kerjasama Event
            </div>
            <h3 class="text-2xl sm:text-3xl font-bold">Punya Rencana Acara di Karawang?</h3>
            <p class="text-xs sm:text-sm text-red-100 leading-relaxed">
                Kolaborasikan lomba, festival musik, pameran, atau kegiatan komunitas Anda bersama Yogya Grand Karawang. Dapatkan venue strategis, panggung, dan dukungan promosi resmi.
            </p>
        </div>

        <div class="flex flex-col sm:flex-row items-center gap-3 w-full md:w-auto">
            <a href="{{ route('partnerships.index') }}"
               class="w-full sm:w-auto text-center bg-white hover:bg-gray-100 text-yogya-red px-6 py-3.5 rounded-md font-bold text-xs transition-colors ">
                Ajukan Proposal Kerjasama
            </a>
            <a href="https://wa.me/6281298765432?text=Halo%20Tim%20Event%20Yogya%20Grand%20Karawang,%20saya%20tertarik%20untuk%20mengajukan%20kerjasama%20event." target="_blank"
               class="w-full sm:w-auto text-center bg-yogya-green hover:bg-yogya-greendark text-white px-6 py-3.5 rounded-md font-bold text-xs transition-colors flex items-center justify-center gap-2">
                <i class="fa-brands fa-whatsapp text-sm"></i> WhatsApp Event
            </a>
        </div>
    </div>
</section>
@endsection

