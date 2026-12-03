@props(['event', 'mode' => 'grid', 'index' => 0, 'total' => 1])

@php
    $isDeck = $mode === 'deck';
@endphp

<div {{ $attributes->merge([
    'class' => ($isDeck
        ? 'deck-card bg-white border border-gray-200/90 rounded-2xl overflow-hidden flex flex-col select-none'
        : 'bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all flex flex-col')
]) }}>
    <!-- Banner Image Container -->
    <div class="relative {{ $isDeck ? 'h-40 sm:h-52' : 'h-48' }} bg-gray-100 overflow-hidden shrink-0">
        <img src="{{ $event->banner_src }}" alt="{{ $event->title }}" draggable="false"
             class="w-full h-full object-cover transition-transform duration-500 {{ $isDeck ? 'deck-card-img pointer-events-none' : '' }}">

        <div class="absolute inset-0 bg-gradient-to-t from-black/35 via-transparent to-black/15 pointer-events-none"></div>

        <!-- Category Badge -->
        <div class="absolute top-3 left-3 bg-gray-900/90 backdrop-blur-sm text-white text-[11px] font-bold px-2.5 py-1 rounded-md shadow-sm">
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

        @if($isDeck && $total > 1)
            <div class="deck-swipe-badge opacity-0 pointer-events-none absolute inset-0 flex items-center justify-center transition-opacity duration-150">
                <span class="deck-swipe-label px-4 py-1.5 rounded-full bg-gray-900/85 text-white text-xs font-bold tracking-wide shadow-lg backdrop-blur-sm border border-white/20">
                    Geser Kartu
                </span>
            </div>
        @endif

        <!-- Countdown Banner Ribbon (Over Banner) -->
        @if($event->countdown_target)
            <div class="absolute bottom-0 inset-x-0 px-3 py-1.5 bg-gray-900/90 backdrop-blur-sm text-white text-[11px] font-mono flex items-center justify-between border-t border-white/10"
                 data-countdown="{{ $event->countdown_target['datetime'] }}"
                 data-countdown-type="{{ $event->countdown_target['type'] }}"
                 title="{{ $event->countdown_target['label'] }}: {{ $event->countdown_target['formatted'] }}">
                <span class="font-sans text-[10px] font-bold flex items-center gap-1.5 {{ $event->countdown_target['type'] === 'opens' ? 'text-yogya-yellow' : 'text-yogya-orange' }}">
                    <i class="fa-solid fa-stopwatch {{ $event->countdown_target['type'] === 'opens' ? 'text-yogya-yellow' : 'text-yogya-orange' }}"></i>
                    {{ $event->countdown_target['type'] === 'opens' ? 'Buka Dlm:' : 'Tutup Dlm:' }}
                </span>
                <span class="font-bold countdown-text text-white">Menghitung...</span>
            </div>
        @endif
    </div>

    <!-- Card Body -->
    <div class="{{ $isDeck ? 'p-4 sm:p-5' : 'p-5' }} flex-1 flex flex-col justify-between">
        <div>
            <!-- Date & Time -->
            <div class="flex items-center justify-between gap-2 text-xs text-gray-500 mb-2">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="flex items-center gap-1 font-medium text-gray-700">
                        <i class="fa-regular fa-calendar text-yogya-red"></i>
                        {{ $event->formatted_date }}
                    </span>
                    <span class="flex items-center gap-1">
                        <i class="fa-regular fa-clock text-gray-400"></i>
                        {{ $event->start_time }}
                    </span>
                </div>
                @if($isDeck && $total > 1)
                    <span class="shrink-0 text-[10px] font-bold text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full">
                        {{ $index + 1 }}/{{ $total }}
                    </span>
                @endif
            </div>

            <h3 class="text-lg font-bold text-gray-900 leading-snug mb-2 hover:text-yogya-red transition-colors">
                <a href="{{ route('events.show', $event->slug) }}" draggable="false" data-no-deck-advance>{{ $event->title }}</a>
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

            <a href="{{ route('events.show', $event->slug) }}" draggable="false" data-no-deck-advance
               class="w-full text-center block {{ $event->is_registration_open ? 'bg-yogya-red hover:bg-yogya-reddark text-white shadow-sm' : 'bg-gray-100 hover:bg-gray-200 text-gray-700' }} py-2.5 rounded-lg font-bold text-xs transition-colors">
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
