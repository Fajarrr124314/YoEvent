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

<!-- Event Catalog Section -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Daftar Kegiatan & Event</h2>
            <p class="text-sm text-gray-500">Menampilkan {{ $events->count() }} event terdaftar</p>
        </div>

        <div class="flex items-center flex-wrap gap-3">
            @if($category !== 'Semua' || $search || $status !== 'ALL')
                <a href="{{ route('home') }}" class="text-xs font-bold text-yogya-red hover:underline flex items-center gap-1 mr-1">
                    <i class="fa-solid fa-arrow-rotate-left"></i> Reset Filter
                </a>
            @endif

            @if($events->isNotEmpty())
                <div class="inline-flex items-center bg-gray-100 border border-gray-200 p-1 rounded-xl" role="group" aria-label="Mode tampilan katalog">
                    <button type="button" id="view-mode-deck"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold transition-all bg-white text-yogya-red shadow-sm">
                        <i class="fa-solid fa-layer-group"></i>
                        <span>Tumpukan</span>
                    </button>
                    <button type="button" id="view-mode-grid"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold transition-all text-gray-600 hover:text-gray-900">
                        <i class="fa-solid fa-grip"></i>
                        <span>Grid</span>
                    </button>
                </div>
            @endif
        </div>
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
        <!-- Interactive Stacked Card Deck View (Default) -->
        <div id="catalog-deck-view">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
                <!-- Left / Center: 3D Stacked Deck Stage -->
                <div class="lg:col-span-7">
                    <div class="relative bg-gradient-to-br from-red-50/80 via-amber-50/40 to-emerald-50/60 border border-gray-200/80 rounded-2xl sm:rounded-3xl px-3.5 pt-4 pb-4 sm:px-10 sm:pt-8 sm:pb-6 overflow-hidden">
                        <!-- Subtle decorative blur blobs -->
                        <div class="pointer-events-none absolute -top-12 -right-12 w-40 h-40 rounded-full bg-yogya-red/10 blur-2xl"></div>
                        <div class="pointer-events-none absolute -bottom-12 -left-12 w-40 h-40 rounded-full bg-yogya-yellow/20 blur-2xl"></div>

                        <!-- Top Hint Bar -->
                        <div class="relative flex items-center justify-between gap-2 mb-4 max-w-[420px] mx-auto">
                            <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-gray-600 bg-white/85 backdrop-blur-sm border border-gray-200/80 px-3 py-1 rounded-full shadow-sm">
                                <i class="fa-solid fa-hand-pointer text-yogya-red"></i>
                                @if($events->count() > 1)
                                    Geser atau klik kartu untuk bergeser
                                @else
                                    Event Unggulan
                                @endif
                            </span>
                            <span id="deck-counter" class="text-xs font-bold text-gray-700 bg-white/90 border border-gray-200/80 px-3 py-1 rounded-full shadow-sm tabular-nums">
                                01 / {{ str_pad($events->count(), 2, '0', STR_PAD_LEFT) }}
                            </span>
                        </div>

                        <!-- Deck Wrapper with Side Arrows -->
                        <div class="relative flex items-center justify-center">
                            @if($events->count() > 1)
                                <button type="button" id="deck-prev-side" aria-label="Event sebelumnya"
                                        class="hidden sm:flex absolute left-0 z-20 w-10 h-10 rounded-full bg-white/95 hover:bg-yogya-red text-gray-700 hover:text-white border border-gray-200 shadow-md items-center justify-center transition-all hover:scale-105 active:scale-95">
                                    <i class="fa-solid fa-chevron-left text-sm"></i>
                                </button>
                            @endif

                            <!-- Card Stack Container -->
                            <div id="event-deck-stage"
                                 class="deck-stage relative w-full max-w-[390px] sm:max-w-[410px] mx-auto"
                                 data-total="{{ $events->count() }}">
                                @foreach($events as $idx => $event)
                                    <x-event-card :event="$event" mode="deck" :index="$idx" :total="$events->count()"
                                                  data-deck-index="{{ $idx }}" />
                                @endforeach
                            </div>

                            @if($events->count() > 1)
                                <button type="button" id="deck-next-side" aria-label="Event berikutnya"
                                        class="hidden sm:flex absolute right-0 z-20 w-10 h-10 rounded-full bg-white/95 hover:bg-yogya-red text-gray-700 hover:text-white border border-gray-200 shadow-md items-center justify-center transition-all hover:scale-105 active:scale-95">
                                    <i class="fa-solid fa-chevron-right text-sm"></i>
                                </button>
                            @endif
                        </div>

                        <!-- Bottom Controls: Prev / Dots / Next -->
                        @if($events->count() > 1)
                            <div class="relative mt-4 flex items-center justify-between gap-2 sm:gap-3 max-w-[410px] mx-auto">
                                <button type="button" id="deck-prev-btn"
                                        class="shrink-0 inline-flex items-center gap-1.5 px-3 sm:px-3.5 py-2 rounded-xl bg-white hover:bg-gray-50 border border-gray-200 text-gray-700 text-xs font-bold shadow-sm transition-all active:scale-95">
                                    <i class="fa-solid fa-arrow-left"></i>
                                    <span class="hidden sm:inline">Sebelumnya</span>
                                    <span class="sm:hidden">Balik</span>
                                </button>

                                <div id="deck-dots" class="flex items-center justify-center gap-1.5 flex-wrap px-1">
                                    @foreach($events as $idx => $event)
                                        <button type="button"
                                                class="deck-dot h-2 rounded-full transition-all duration-300 {{ $idx === 0 ? 'w-6 bg-yogya-red' : 'w-2 bg-gray-300 hover:bg-gray-400' }}"
                                                data-deck-target="{{ $idx }}"
                                                aria-label="Lihat event {{ $idx + 1 }}: {{ $event->title }}"></button>
                                    @endforeach
                                </div>

                                <button type="button" id="deck-next-btn"
                                        class="shrink-0 inline-flex items-center gap-1.5 px-3 sm:px-3.5 py-2 rounded-xl bg-yogya-red hover:bg-yogya-reddark text-white text-xs font-bold shadow-sm transition-all active:scale-95">
                                    <span class="hidden sm:inline">Berikutnya</span>
                                    <span class="sm:hidden">Lanjut</span>
                                    <i class="fa-solid fa-arrow-right"></i>
                                </button>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Right: Interactive Event Queue / Spotlight (Desktop) -->
                <div class="hidden lg:block lg:col-span-5 space-y-4">
                    <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm">
                        <div class="flex items-center justify-between gap-2 pb-3 mb-3 border-b border-gray-100">
                            <div>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-yogya-red">Antrean Kartu Event</span>
                                <h3 class="text-base font-bold text-gray-900">Pilih Cepat atau Geser Tumpukan</h3>
                            </div>
                            <span class="text-xs font-semibold text-gray-500 bg-gray-100 px-2.5 py-1 rounded-lg">
                                {{ $events->count() }} Event
                            </span>
                        </div>

                        <div id="deck-queue-list" class="space-y-2.5 max-h-[420px] overflow-y-auto pr-1">
                            @foreach($events as $idx => $event)
                                <button type="button"
                                        data-deck-queue="{{ $idx }}"
                                        class="deck-queue-item w-full text-left flex items-center gap-3 p-2.5 rounded-xl border transition-all {{ $idx === 0 ? 'bg-red-50/70 border-yogya-red/40 shadow-sm' : 'bg-gray-50/60 hover:bg-gray-100/80 border-gray-200/70' }}">
                                    <div class="relative w-14 h-14 rounded-lg overflow-hidden bg-gray-200 shrink-0">
                                        <img src="{{ $event->banner_src }}" alt="{{ $event->title }}" class="w-full h-full object-cover">
                                        <span class="deck-queue-num absolute top-1 left-1 w-5 h-5 rounded-md text-[10px] font-bold flex items-center justify-center {{ $idx === 0 ? 'bg-yogya-red text-white' : 'bg-gray-900/75 text-white' }}">
                                            {{ $idx + 1 }}
                                        </span>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center gap-2 text-[11px] text-gray-500 mb-0.5">
                                            <span class="font-semibold text-gray-700 truncate">{{ $event->formatted_date }}</span>
                                            <span>•</span>
                                            <span class="font-bold {{ $event->is_paid ? 'text-gray-800' : 'text-yogya-green' }}">{{ $event->formatted_price }}</span>
                                        </div>
                                        <div class="text-sm font-bold text-gray-900 truncate">{{ $event->title }}</div>
                                        <div class="text-[11px] text-gray-500 truncate">
                                            Sisa kuota: <strong class="{{ $event->available_quota <= 10 ? 'text-yogya-red' : 'text-gray-700' }}">{{ $event->available_quota }}/{{ $event->quota }}</strong>
                                        </div>
                                    </div>
                                    <i class="deck-queue-arrow fa-solid fa-chevron-right text-xs {{ $idx === 0 ? 'text-yogya-red' : 'text-gray-300' }}"></i>
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Classic Grid View (Toggleable) -->
        <div id="catalog-grid-view" class="hidden grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($events as $event)
                <x-event-card :event="$event" mode="grid" />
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

@push('styles')
<style>
    .deck-stage {
        isolation: isolate;
        touch-action: pan-y;
        min-height: 390px;
        perspective: 1200px;
    }
    @media (min-width: 640px) {
        .deck-stage {
            min-height: 470px;
        }
    }
    .deck-card {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        cursor: grab;
        transform-origin: 50% 80%;
        will-change: transform, opacity;
        transition:
            transform 440ms cubic-bezier(0.22, 1, 0.36, 1),
            opacity 320ms ease,
            box-shadow 320ms ease,
            filter 320ms ease;
    }
    .deck-card.is-dragging {
        cursor: grabbing;
        transition: none !important;
    }
    .deck-card.is-front:hover .deck-card-img {
        transform: scale(1.03);
    }
    .deck-card.is-behind {
        cursor: pointer;
    }
    .deck-card.is-behind:hover {
        filter: brightness(0.99);
    }
    .deck-card.is-no-transition {
        transition: none !important;
    }
    #deck-queue-list::-webkit-scrollbar {
        width: 5px;
    }
    #deck-queue-list::-webkit-scrollbar-thumb {
        background-color: #D1D5DB;
        border-radius: 9999px;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const deckView = document.getElementById('catalog-deck-view');
    const gridView = document.getElementById('catalog-grid-view');
    const btnDeck = document.getElementById('view-mode-deck');
    const btnGrid = document.getElementById('view-mode-grid');

    const stage = document.getElementById('event-deck-stage');
    if (!stage) return;

    const cards = Array.from(stage.querySelectorAll('.deck-card'));
    const total = cards.length;
    const counterEl = document.getElementById('deck-counter');
    const dots = Array.from(document.querySelectorAll('.deck-dot'));
    const queueItems = Array.from(document.querySelectorAll('.deck-queue-item'));
    const queueList = document.getElementById('deck-queue-list');

    let activeIndex = 0;
    let flyingIndex = null;
    let flyTimer = null;

    function isMobileViewport() {
        return window.innerWidth < 640;
    }

    function getStackPose(pos) {
        const mobile = isMobileViewport();
        if (pos === 0) {
            return { x: 0, y: 0, scale: 1, rot: 0, opacity: 1, z: 40, pe: 'auto', shadow: '0 22px 45px -12px rgba(17, 24, 39, 0.22), 0 0 0 1px rgba(216, 26, 34, 0.10)' };
        }
        if (pos === 1) {
            return {
                x: mobile ? 0 : 22,
                y: mobile ? 13 : 12,
                scale: mobile ? 0.945 : 0.955,
                rot: mobile ? 0 : 2.2,
                opacity: 0.96,
                z: 30,
                pe: 'auto',
                shadow: '0 14px 30px -10px rgba(17, 24, 39, 0.14)'
            };
        }
        if (pos === 2) {
            return {
                x: mobile ? 0 : 40,
                y: mobile ? 25 : 22,
                scale: mobile ? 0.89 : 0.91,
                rot: mobile ? 0 : 4.2,
                opacity: 0.88,
                z: 20,
                pe: 'auto',
                shadow: '0 10px 24px -10px rgba(17, 24, 39, 0.12)'
            };
        }
        if (pos === 3) {
            return {
                x: mobile ? 0 : 54,
                y: mobile ? 36 : 30,
                scale: mobile ? 0.835 : 0.865,
                rot: mobile ? 0 : 6.0,
                opacity: 0.72,
                z: 10,
                pe: 'auto',
                shadow: '0 8px 18px -10px rgba(17, 24, 39, 0.10)'
            };
        }
        return {
            x: mobile ? 0 : 60,
            y: mobile ? 40 : 34,
            scale: mobile ? 0.80 : 0.83,
            rot: mobile ? 0 : 6.5,
            opacity: 0,
            z: 1,
            pe: 'none',
            shadow: 'none'
        };
    }

    function syncStageHeight() {
        if (!cards.length) return;
        cards.forEach(c => { c.style.minHeight = ''; });
        const maxH = Math.max(...cards.map(c => c.offsetHeight), isMobileViewport() ? 370 : 430);
        cards.forEach(c => { c.style.minHeight = maxH + 'px'; });
        const extraBottom = total > 1 ? (Math.min(total - 1, 3) * 12 + 14) : 4;
        stage.style.height = (maxH + extraBottom) + 'px';
    }

    function updateIndicators() {
        if (counterEl) {
            const cur = String(activeIndex + 1).padStart(2, '0');
            const tot = String(total).padStart(2, '0');
            counterEl.textContent = `${cur} / ${tot}`;
        }

        dots.forEach((dot, i) => {
            if (i === activeIndex) {
                dot.className = 'deck-dot h-2 w-6 rounded-full transition-all duration-300 bg-yogya-red';
            } else {
                dot.className = 'deck-dot h-2 w-2 rounded-full transition-all duration-300 bg-gray-300 hover:bg-gray-400';
            }
        });

        queueItems.forEach((item, i) => {
            const num = item.querySelector('.deck-queue-num');
            const arrow = item.querySelector('.deck-queue-arrow');
            if (i === activeIndex) {
                item.className = 'deck-queue-item w-full text-left flex items-center gap-3 p-2.5 rounded-xl border transition-all bg-red-50/70 border-yogya-red/40 shadow-sm';
                if (num) num.className = 'deck-queue-num absolute top-1 left-1 w-5 h-5 rounded-md text-[10px] font-bold flex items-center justify-center bg-yogya-red text-white';
                if (arrow) arrow.className = 'deck-queue-arrow fa-solid fa-chevron-right text-xs text-yogya-red';
                if (queueList) {
                    const top = item.offsetTop - queueList.offsetTop;
                    const bottom = top + item.offsetHeight;
                    if (top < queueList.scrollTop || bottom > queueList.scrollTop + queueList.clientHeight) {
                        queueList.scrollTo({ top: Math.max(0, top - 16), behavior: 'smooth' });
                    }
                }
            } else {
                item.className = 'deck-queue-item w-full text-left flex items-center gap-3 p-2.5 rounded-xl border transition-all bg-gray-50/60 hover:bg-gray-100/80 border-gray-200/70';
                if (num) num.className = 'deck-queue-num absolute top-1 left-1 w-5 h-5 rounded-md text-[10px] font-bold flex items-center justify-center bg-gray-900/75 text-white';
                if (arrow) arrow.className = 'deck-queue-arrow fa-solid fa-chevron-right text-xs text-gray-300';
            }
        });
    }

    function applyPose(card, pose) {
        card.style.transform = `translate3d(${pose.x}px, ${pose.y}px, 0) scale(${pose.scale}) rotate(${pose.rot}deg)`;
        card.style.opacity = String(pose.opacity);
        card.style.zIndex = String(pose.z);
        card.style.pointerEvents = pose.pe;
        card.style.boxShadow = pose.shadow;
    }

    function renderDeck() {
        cards.forEach((card, i) => {
            if (i === flyingIndex) return;
            const pos = (i - activeIndex + total) % total;
            const pose = getStackPose(pos);
            card.classList.toggle('is-front', pos === 0);
            card.classList.toggle('is-behind', pos > 0);
            const badge = card.querySelector('.deck-swipe-badge');
            if (badge) badge.style.opacity = '0';
            applyPose(card, pose);
        });
        updateIndicators();
    }

    function stepDeck(delta, flyDir) {
        if (total <= 1) return;

        // Clear previous flying card if user clicks/swipes quickly
        if (flyTimer) {
            clearTimeout(flyTimer);
            flyTimer = null;
            if (flyingIndex !== null && cards[flyingIndex]) {
                cards[flyingIndex].classList.remove('is-no-transition');
            }
            flyingIndex = null;
        }

        const oldIndex = activeIndex;
        const outgoing = cards[oldIndex];
        activeIndex = (activeIndex + delta + total) % total;

        flyingIndex = oldIndex;
        const dirSign = flyDir === 'right' ? 1 : -1;
        outgoing.classList.remove('is-front', 'is-behind', 'is-dragging');
        const badge = outgoing.querySelector('.deck-swipe-badge');
        if (badge) badge.style.opacity = '0';

        outgoing.style.zIndex = '50';
        outgoing.style.pointerEvents = 'none';
        outgoing.style.transform = `translate3d(${dirSign * 112}%, 16px, 0) rotate(${dirSign * 11}deg) scale(0.92)`;
        outgoing.style.opacity = '0';

        renderDeck();

        flyTimer = setTimeout(() => {
            flyingIndex = null;
            flyTimer = null;
            // Snap quietly behind the stack without sweeping across the screen
            const pos = (oldIndex - activeIndex + total) % total;
            const targetPose = getStackPose(pos);
            outgoing.classList.add('is-no-transition');
            outgoing.style.zIndex = String(targetPose.z);
            outgoing.style.transform = `translate3d(${targetPose.x}px, ${targetPose.y}px, 0) scale(${targetPose.scale}) rotate(${targetPose.rot}deg)`;
            outgoing.style.opacity = '0';
            void outgoing.offsetWidth;
            outgoing.classList.remove('is-no-transition');
            renderDeck();
        }, 270);
    }

    function goTo(targetIdx) {
        if (total <= 1 || targetIdx === activeIndex) return;
        const forwardDist = (targetIdx - activeIndex + total) % total;
        const backwardDist = (activeIndex - targetIdx + total) % total;
        if (forwardDist === 1) {
            stepDeck(1, 'left');
            return;
        }
        if (backwardDist === 1) {
            stepDeck(-1, 'right');
            return;
        }
        activeIndex = targetIdx;
        renderDeck();
    }

    // Pointer drag & click handling
    let pointerDown = false;
    let isDragging = false;
    let activePointerId = null;
    let startX = 0;
    let startY = 0;
    let startTime = 0;
    let currentDx = 0;
    let pressedCardIndex = null;

    stage.addEventListener('pointerdown', (e) => {
        if (e.button !== undefined && e.button !== 0) return;
        if (e.target.closest('a, button, input, select, textarea, [data-no-deck-advance]')) return;

        const cardEl = e.target.closest('.deck-card');
        if (!cardEl) return;

        pressedCardIndex = parseInt(cardEl.getAttribute('data-deck-index'), 10);
        pointerDown = true;
        isDragging = false;
        activePointerId = e.pointerId;
        startX = e.clientX;
        startY = e.clientY;
        startTime = Date.now();
        currentDx = 0;
    });

    window.addEventListener('pointermove', (e) => {
        if (!pointerDown || e.pointerId !== activePointerId) return;

        const dx = e.clientX - startX;
        const dy = e.clientY - startY;

        if (!isDragging) {
            if (Math.abs(dx) < 8 && Math.abs(dy) < 8) return;
            // Let mobile vertical scroll win if gesture is mostly vertical
            if (Math.abs(dy) > Math.abs(dx)) {
                pointerDown = false;
                return;
            }
            if (pressedCardIndex !== activeIndex) return;
            isDragging = true;
            try { stage.setPointerCapture(e.pointerId); } catch (_) {}
            cards[activeIndex].classList.add('is-dragging');
        }

        currentDx = dx;
        const front = cards[activeIndex];
        const rot = Math.max(-12, Math.min(12, dx * 0.045));
        const tiltY = Math.max(-20, Math.min(20, dy * 0.15));
        front.style.transform = `translate3d(${dx}px, ${tiltY}px, 0) rotate(${rot}deg) scale(1.015)`;

        // Live badge & under-card peek interpolation
        const progress = Math.min(1, Math.abs(dx) / 140);
        const badge = front.querySelector('.deck-swipe-badge');
        const label = front.querySelector('.deck-swipe-label');
        if (badge && label && total > 1) {
            badge.style.opacity = String(Math.min(1, Math.max(0, (Math.abs(dx) - 24) / 70)));
            label.textContent = dx < 0 ? '← Event Berikutnya' : 'Event Sebelumnya →';
        }

        if (total > 1) {
            const nextCard = cards[(activeIndex + 1) % total];
            if (nextCard && ((activeIndex + 1) % total) !== flyingIndex) {
                const p1 = getStackPose(1);
                const p0 = getStackPose(0);
                const lerp = (a, b) => a + (b - a) * progress;
                nextCard.style.transform = `translate3d(${lerp(p1.x, p0.x)}px, ${lerp(p1.y, p0.y)}px, 0) scale(${lerp(p1.scale, p0.scale)}) rotate(${lerp(p1.rot, p0.rot)}deg)`;
            }
        }
    });

    function finishPointer(e) {
        if (!pointerDown || e.pointerId !== activePointerId) return;
        pointerDown = false;
        try {
            if (stage.hasPointerCapture(e.pointerId)) {
                stage.releasePointerCapture(e.pointerId);
            }
        } catch (_) {}

        const front = cards[activeIndex];
        if (front) front.classList.remove('is-dragging');

        if (isDragging) {
            isDragging = false;
            const elapsed = Math.max(1, Date.now() - startTime);
            const velocity = Math.abs(currentDx) / elapsed;
            if (total > 1 && (Math.abs(currentDx) > 68 || velocity > 0.48)) {
                stepDeck(currentDx < 0 ? 1 : -1, currentDx < 0 ? 'left' : 'right');
            } else {
                renderDeck();
            }
            return;
        }

        // Clean click / tap (not dragged)
        if (pressedCardIndex !== null && total > 1) {
            if (pressedCardIndex !== activeIndex) {
                goTo(pressedCardIndex);
            } else {
                stepDeck(1, 'left');
            }
        }
    }

    window.addEventListener('pointerup', finishPointer);
    window.addEventListener('pointercancel', finishPointer);

    // Buttons & dots & queue bindings
    document.getElementById('deck-prev-btn')?.addEventListener('click', () => stepDeck(-1, 'right'));
    document.getElementById('deck-next-btn')?.addEventListener('click', () => stepDeck(1, 'left'));
    document.getElementById('deck-prev-side')?.addEventListener('click', () => stepDeck(-1, 'right'));
    document.getElementById('deck-next-side')?.addEventListener('click', () => stepDeck(1, 'left'));

    dots.forEach(dot => {
        dot.addEventListener('click', () => {
            goTo(parseInt(dot.getAttribute('data-deck-target'), 10));
        });
    });

    queueItems.forEach(item => {
        item.addEventListener('click', () => {
            goTo(parseInt(item.getAttribute('data-deck-queue'), 10));
        });
    });

    document.addEventListener('keydown', (e) => {
        if (deckView.classList.contains('hidden')) return;
        if (['INPUT', 'SELECT', 'TEXTAREA'].includes(document.activeElement?.tagName)) return;
        if (e.key === 'ArrowRight') stepDeck(1, 'left');
        if (e.key === 'ArrowLeft') stepDeck(-1, 'right');
    });

    // Mode switcher (Tumpukan <-> Grid)
    function setViewMode(mode) {
        const isGrid = mode === 'grid';
        deckView.classList.toggle('hidden', isGrid);
        gridView.classList.toggle('hidden', !isGrid);

        if (btnDeck && btnGrid) {
            btnDeck.className = isGrid
                ? 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold transition-all text-gray-600 hover:text-gray-900'
                : 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold transition-all bg-white text-yogya-red shadow-sm';
            btnGrid.className = isGrid
                ? 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold transition-all bg-white text-yogya-red shadow-sm'
                : 'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold transition-all text-gray-600 hover:text-gray-900';
        }

        if (!isGrid) {
            requestAnimationFrame(() => {
                syncStageHeight();
                renderDeck();
            });
        }
    }

    btnDeck?.addEventListener('click', () => setViewMode('deck'));
    btnGrid?.addEventListener('click', () => setViewMode('grid'));

    // Init layout
    syncStageHeight();
    renderDeck();

    window.addEventListener('resize', () => {
        if (!deckView.classList.contains('hidden')) {
            syncStageHeight();
            renderDeck();
        }
    });

    cards.forEach(card => {
        const img = card.querySelector('img');
        if (img && !img.complete) {
            img.addEventListener('load', syncStageHeight, { once: true });
        }
    });
});
</script>
@endpush
@endsection

