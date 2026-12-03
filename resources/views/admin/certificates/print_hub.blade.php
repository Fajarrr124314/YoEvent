@extends('layouts.admin')

@section('title', 'Cetak Sertifikat A4 Landscape - Admin Yogya Grand Karawang')
@section('page_title', 'Generator & Cetak Sertifikat Peserta')

@push('styles')
<!-- Load Google Font Montserrat -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800;900&display=swap" rel="stylesheet">

<style>
    /* PREVIEW CONTAINER ON SCREEN */
    #certificate-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 30px;
        width: 100%;
        margin-top: 20px;
    }

    /* A4 LANDSCAPE PAGE DEFINITION */
    .cert-page {
        width: 297mm;
        height: 210mm;
        position: relative;
        background-size: 100% 100%;
        background-position: center;
        background-repeat: no-repeat;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        background-color: #ffffff;
        overflow: hidden;
        border-radius: 4px;
        flex-shrink: 0;
    }

    /* PARTICIPANT NAME TEXT */
    .name-text {
        position: absolute;
        left: 50%;
        top: 52.8%;
        transform: translate(-50%, -50%);
        width: 65%;
        text-align: center;
        font-family: 'Montserrat', sans-serif;
        font-weight: 800;
        font-size: 32pt;
        color: #111827;
        line-height: 1.15;
        word-wrap: break-word;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        user-select: none;
        z-index: 5;
    }

    /* QR CODE & AUTHENTICITY VALIDATION BLOCK */
    .qr-block {
        position: absolute;
        text-align: center;
        user-select: none;
        z-index: 10;
        cursor: grab;
        touch-action: none;
    }
    .qr-block:active,
    .qr-block.is-dragging {
        cursor: grabbing !important;
        outline: 2px dashed #D81A22 !important;
        outline-offset: 4px;
        z-index: 20;
    }
    .qr-block:hover {
        outline: 1.5px dashed #009640;
        outline-offset: 3px;
    }
    .qr-box-inner {
        background: #ffffff;
        padding: 5px;
        border-radius: 8px;
        display: inline-block;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.12);
        border: 1px solid rgba(0, 0, 0, 0.08);
        line-height: 0;
    }
    /* Sembunyikan elemen duplikat dari qrcodejs (hanya tampilkan 1 QR tunggal yang bersih) */
    .qr-box-inner canvas,
    .qr-box-inner img {
        margin: 0 auto;
        vertical-align: middle;
    }
    .qr-box-inner canvas[style*="display: none"],
    .qr-box-inner img[style*="display: none"] {
        display: none !important;
    }
    .qr-box-inner canvas:not([style*="display: none"]) {
        display: block;
    }
    .qr-box-inner img:not([style*="display: none"]) {
        display: block;
    }
    /* Ketika tag img sudah terisi oleh qrcodejs, pastikan canvas langsung disembunyikan */
    .qr-box-inner:has(img[src]:not([src=""]):not([style*="display: none"])) canvas {
        display: none !important;
    }
    .qr-cert-number {
        font-family: 'Montserrat', sans-serif;
        font-weight: 800;
        font-size: 7.5pt;
        color: #111827;
        margin-top: 3.5px;
        letter-spacing: 0.4px;
        white-space: nowrap;
    }
    .qr-subtext {
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: 5.5pt;
        color: #4b5563;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        white-space: nowrap;
        margin-top: 1px;
    }

    /* LAYOUT: kontrol di kiri, preview kecil & tetap terlihat di kanan (layar lebar) */
    .hub-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 1.5rem;
        align-items: start;
    }
    .hub-preview {
        min-width: 0;
    }
    .cert-zoom-scroll-box {
        overflow: auto;
        max-height: calc(100vh - 6rem);
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        padding: 8px;
    }
    /* PREVIEW DIPERKECIL: default 34% (28% di mobile). Saat cetak tetap 100% (lihat @media print). */
    .cert-zoom-wrapper {
        zoom: var(--preview-zoom, 0.34);
        transform-origin: top center;
        transition: zoom 0.1s ease-out;
    }
    @media screen and (max-width: 640px) {
        .cert-zoom-wrapper {
            zoom: var(--preview-zoom, 0.28);
        }
    }
    @media screen and (min-width: 1280px) {
        .hub-grid {
            grid-template-columns: minmax(0, 1fr) 420px;
        }
        .hub-preview {
            position: sticky;
            top: 1.5rem;
        }
    }

    /* STRICT PRINT SETTINGS FOR 100% EXACT A4 LANDSCAPE */
    @media print {
        @page {
            size: A4 landscape;
            margin: 0 !important;
        }

        *, *::before, *::after {
            box-shadow: none !important;
            text-shadow: none !important;
        }

        html, body {
            width: 297mm !important;
            height: 210mm !important;
            min-width: 297mm !important;
            margin: 0 !important;
            padding: 0 !important;
            background: #ffffff !important;
            overflow: visible !important;
            display: block !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            color-adjust: exact !important;
        }

        .no-print,
        #mobile-topbar,
        #sidebar,
        #sidebar-backdrop,
        header,
        footer,
        nav,
        aside,
        .admin-header,
        #custom_confirm_modal,
        div.px-6.pt-4 {
            display: none !important;
            visibility: hidden !important;
            height: 0 !important;
            width: 0 !important;
            margin: 0 !important;
            padding: 0 !important;
            overflow: hidden !important;
        }

        /* Hilangkan pembungkus admin layout & grid */
        body > div,
        .flex-1,
        main,
        .hub-grid,
        .hub-preview,
        .cert-zoom-scroll-box,
        .cert-zoom-wrapper,
        #certificate-container {
            display: block !important;
            position: static !important;
            width: 297mm !important;
            max-width: 297mm !important;
            min-width: 297mm !important;
            height: auto !important;
            max-height: none !important;
            margin: 0 !important;
            padding: 0 !important;
            border: none !important;
            border-radius: 0 !important;
            background: transparent !important;
            box-shadow: none !important;
            overflow: visible !important;
            zoom: 1 !important;
            -moz-transform: none !important;
            transform: none !important;
            float: none !important;
        }

        .cert-page {
            width: 297mm !important;
            height: 210mm !important;
            min-width: 297mm !important;
            max-width: 297mm !important;
            min-height: 210mm !important;
            max-height: 210mm !important;
            margin: 0 !important;
            padding: 0 !important;
            box-shadow: none !important;
            border: none !important;
            border-radius: 0 !important;
            page-break-after: always !important;
            break-after: page !important;
            page-break-inside: avoid !important;
            break-inside: avoid !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            color-adjust: exact !important;
            position: relative !important;
            box-sizing: border-box !important;
            overflow: hidden !important;
            background-size: 100% 100% !important;
            background-position: center !important;
            background-repeat: no-repeat !important;
        }

        .cert-page:last-child {
            page-break-after: auto !important;
            break-after: auto !important;
        }

        .qr-box-inner {
            background: #ffffff !important;
            box-shadow: none !important;
            border: none !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .qr-box-inner canvas[style*="display: none"],
        .qr-box-inner img[style*="display: none"] {
            display: none !important;
        }

        .qr-box-inner:has(img[src]:not([src=""]):not([style*="display: none"])) canvas {
            display: none !important;
        }

        .qr-block {
            cursor: default !important;
            outline: none !important;
        }
    }
</style>
@endpush

@section('content')
<div class="hub-grid">

    <!-- KOLOM KIRI: KONTROL -->
    <div class="no-print bg-white rounded-lg p-5 border border-gray-200 space-y-5 min-w-0">

        <!-- Judul -->
        <div class="flex items-start justify-between gap-3 pb-4 border-b border-gray-100">
            <div>
                <h1 class="text-lg font-bold text-gray-900">Cetak Sertifikat Peserta</h1>
                <p class="text-xs text-gray-500 mt-0.5">A4 Landscape, dengan QR Code verifikasi.</p>
            </div>
            <button type="button" id="btn-print-top" onclick="triggerPrint()"
                    class="hidden shrink-0 bg-yogya-green hover:bg-yogya-greendark text-white px-3 py-2 rounded-md font-semibold text-xs transition-colors flex items-center gap-2">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Semua</span>
            </button>
        </div>

        <!-- Langkah 1: Event -->
        <div class="space-y-2">
            <div class="text-sm font-semibold text-gray-800">1. Pilih event</div>
            <form id="event-select-form" action="{{ route('admin.certificates.print_hub') }}" method="GET" class="space-y-2">
                <select name="event_id" onchange="this.form.submit()"
                        class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-800 focus:outline-none focus:border-yogya-red">
                    <option value="">-- Pilih event --</option>
                    @foreach($events as $ev)
                        <option value="{{ $ev->id }}" {{ ($selectedEvent && $selectedEvent->id === $ev->id) ? 'selected' : '' }}>
                            {{ !empty($ev->archived_at) ? '[Arsip] ' : '' }}{{ $ev->title }} ({{ $ev->formatted_date }} — {{ $ev->total_registered }} peserta)
                        </option>
                    @endforeach
                </select>
                <select name="filter" onchange="this.form.submit()"
                        class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-800 focus:outline-none focus:border-yogya-red">
                    <option value="all" {{ $filter === 'all' ? 'selected' : '' }}>Semua pendaftar ({{ $selectedEvent ? $selectedEvent->total_registered : 0 }})</option>
                    <option value="checked_in" {{ $filter === 'checked_in' ? 'selected' : '' }}>Hanya yang hadir ({{ $selectedEvent ? $selectedEvent->checked_in_count : 0 }})</option>
                </select>
            </form>
        </div>

        @if($selectedEvent)
            <!-- Info Link ke Sertifikat Juara jika ada lomba -->
            @if(($winnerCount ?? 0) > 0)
                <div class="p-2.5 bg-amber-50 border border-amber-200 rounded-md text-xs flex items-center justify-between gap-2">
                    <div class="flex items-center gap-1.5 text-amber-900 font-medium">
                        <i class="fa-solid fa-trophy text-amber-600"></i>
                        <span>Ada <strong>{{ $winnerCount }} pemenang lomba</strong> di acara ini.</span>
                    </div>
                    <a href="{{ route('admin.certificates.winner_hub', ['event_id' => $selectedEvent->id]) }}"
                       class="text-xs font-bold text-amber-800 hover:text-amber-900 underline whitespace-nowrap">
                        Buka Sertifikat Juara &rarr;
                    </a>
                </div>
            @endif

            <!-- Status template -->
            <div class="flex flex-wrap items-center gap-2 text-xs">
                <span class="font-semibold text-gray-900">{{ $selectedEvent->title }}</span>
                <span class="text-gray-400">·</span>
                <span class="text-gray-600">{{ $participantCount }} nama peserta</span>
                @if($selectedEvent->certificate_template_path)
                    <span class="inline-flex px-2 py-0.5 rounded-md bg-green-100 text-green-800 font-semibold">Desain Peserta Tersimpan</span>
                @else
                    <span class="inline-flex px-2 py-0.5 rounded-md bg-orange-100 text-orange-800 font-semibold">Belum ada desain</span>
                @endif
            </div>

            <!-- Langkah 2: Desain Sertifikat Peserta -->
            <div class="space-y-3 pt-4 border-t border-gray-100">
                <div class="flex items-center justify-between gap-2">
                    <div class="text-sm font-semibold text-gray-800">
                        2. Desain sertifikat peserta (JPG/PNG)
                    </div>
                    @if($selectedEvent->template_src)
                        <button type="button" onclick="useSavedTemplate()" class="text-xs font-semibold text-yogya-red hover:underline">
                            Pakai desain tersimpan
                        </button>
                    @endif
                </div>

                <div class="flex items-center gap-2">
                    <div id="template-thumb-wrapper" class="w-12 h-9 bg-gray-100 border border-gray-300 rounded-md overflow-hidden flex items-center justify-center shrink-0">
                        <img id="template-thumb-img"
                             src="{{ $selectedEvent->template_src ?? '' }}"
                             alt="Template"
                             class="{{ $selectedEvent->template_src ? '' : 'hidden' }} w-full h-full object-cover">
                        <i id="template-thumb-empty" class="{{ $selectedEvent->template_src ? 'hidden' : '' }} fa-solid fa-image text-gray-300"></i>
                    </div>
                    <input type="file" id="bg-input" accept="image/jpeg,image/png,image/webp"
                           class="flex-1 min-w-0 text-xs text-gray-700 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-yogya-red file:text-white hover:file:bg-yogya-reddark">
                </div>

                <div class="flex items-center justify-between text-[11px] text-gray-500">
                    <span>File gambar JPG/PNG, rasio A4 landscape (297x210mm), maks 8MB.</span>
                </div>

                <button type="button" onclick="saveTemplateToDatabase()" id="btn-save-template-db"
                        class="w-full bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 px-3 py-2 rounded-md text-xs font-semibold transition-colors flex items-center justify-center gap-2">
                    <i class="fa-solid fa-database"></i>
                    <span>Simpan desain sertifikat ke database</span>
                </button>
            </div>

            <!-- Langkah 3: Nama -->
            <div class="space-y-2 pt-4 border-t border-gray-100">
                <div class="flex items-center justify-between gap-2">
                    <div class="text-sm font-semibold text-gray-800">3. Daftar nama peserta</div>
                    <span class="text-xs text-gray-500"><span id="names-count-badge">{{ $participantCount }}</span> nama</span>
                </div>
                <textarea id="names-input" rows="5"
                          placeholder="Satu baris untuk satu nama"
                          class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-xs font-mono text-gray-900 focus:outline-none focus:border-yogya-red leading-relaxed">{{ $namesText }}</textarea>
                <div class="flex items-center justify-between text-[11px] text-gray-500">
                    <span>Otomatis huruf kapital saat dicetak.</span>
                    <button type="button" onclick="forceUppercaseNames()" class="text-yogya-red font-semibold hover:underline">Kapitalkan semua</button>
                </div>
            </div>

            <!-- Langkah 4: Posisi & ukuran nama -->
            <div class="space-y-4 pt-4 border-t border-gray-100">
                <div class="text-sm font-semibold text-gray-800">4. Posisi & ukuran nama peserta</div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="text-xs font-medium text-gray-700">Posisi vertikal nama</label>
                        <span id="slider-val" class="font-mono text-xs font-semibold text-yogya-red">{{ $selectedEvent->certificate_top_pos ?? '52.8' }}%</span>
                    </div>
                    <input type="range" id="top-slider" min="30" max="85" step="0.1"
                           value="{{ $selectedEvent->certificate_top_pos ?? '52.8' }}"
                           class="w-full accent-yogya-red cursor-pointer">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="text-xs font-medium text-gray-700">Ukuran font nama</label>
                        <span id="size-val" class="font-mono text-xs font-semibold text-yogya-green">{{ $selectedEvent->certificate_font_size ?? '32' }}pt</span>
                    </div>
                    <input type="range" id="size-slider" min="16" max="60" step="1"
                           value="{{ $selectedEvent->certificate_font_size ?? '32' }}"
                           class="w-full accent-yogya-green cursor-pointer">
                </div>
            </div>

            <!-- Langkah 5: QR -->
            <div class="space-y-4 pt-4 border-t border-gray-100">
                <div class="flex items-center justify-between gap-2">
                    <div class="text-sm font-semibold text-gray-800">5. QR code & nomor</div>
                    <label class="inline-flex items-center gap-2 cursor-pointer select-none text-xs font-semibold text-gray-700">
                        <input type="checkbox" id="show-qr-toggle"
                               {{ ($selectedEvent->certificate_show_qr ?? true) ? 'checked' : '' }}
                               onchange="toggleQRVisibility(this)"
                               class="w-4 h-4 accent-yogya-green">
                        <span id="qr-toggle-label" class="{{ ($selectedEvent->certificate_show_qr ?? true) ? 'text-yogya-green' : 'text-gray-400' }}">
                            {{ ($selectedEvent->certificate_show_qr ?? true) ? 'Tampil' : 'Disembunyikan' }}
                        </span>
                    </label>
                </div>

                @php
                    $savedQrPos = $selectedEvent->certificate_qr_position ?? 'bottom_center';
                    $savedQrTop = $selectedEvent->certificate_qr_top_pos ?? '83.5';
                    $savedQrLeft = $selectedEvent->certificate_qr_left_pos ?? ($savedQrPos === 'bottom_left' ? '14.0' : (($savedQrPos === 'bottom_right') ? '86.0' : '50.0'));
                @endphp

                <div class="space-y-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Preset posisi QR</label>
                        <select id="qr-pos-select" onchange="updateQRPositionPreset(this.value)"
                                class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-xs text-gray-800 focus:outline-none focus:border-yogya-red">
                            <option value="bottom_center" {{ ($savedQrPos === 'bottom_center') ? 'selected' : '' }}>Bawah tengah (Preset)</option>
                            <option value="bottom_left" {{ ($savedQrPos === 'bottom_left') ? 'selected' : '' }}>Pojok kiri bawah (Preset)</option>
                            <option value="bottom_right" {{ ($savedQrPos === 'bottom_right') ? 'selected' : '' }}>Pojok kanan bawah (Preset)</option>
                            <option value="custom" {{ ($savedQrPos === 'custom') ? 'selected' : '' }}>Bebas / Geser Langsung (Drag)</option>
                        </select>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="text-xs font-medium text-gray-700">Posisi horizontal QR (X)</label>
                            <span id="qr-left-val" class="font-mono text-xs font-semibold text-yogya-green">{{ $savedQrLeft }}%</span>
                        </div>
                        <input type="range" id="qr-left-slider" min="3" max="97" step="0.1"
                               value="{{ $savedQrLeft }}"
                               class="w-full accent-yogya-green cursor-pointer">
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="text-xs font-medium text-gray-700">Posisi vertikal QR (Y)</label>
                            <span id="qr-top-val" class="font-mono text-xs font-semibold text-yogya-red">{{ $savedQrTop }}%</span>
                        </div>
                        <input type="range" id="qr-top-slider" min="5" max="95" step="0.1"
                               value="{{ $savedQrTop }}"
                               class="w-full accent-yogya-red cursor-pointer">
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="text-xs font-medium text-gray-700">Ukuran QR</label>
                            <span id="qr-size-val" class="font-mono text-xs font-semibold text-yogya-green">{{ $selectedEvent->certificate_qr_size ?? '75' }}px</span>
                        </div>
                        <input type="range" id="qr-size-slider" min="45" max="140" step="1"
                               value="{{ $selectedEvent->certificate_qr_size ?? '75' }}"
                               class="w-full accent-yogya-green cursor-pointer">
                    </div>

                    <div class="p-2.5 rounded-md bg-gray-50 border border-gray-200 text-[11px] text-gray-600 space-y-1">
                        <div class="font-semibold text-gray-800 flex items-center gap-1.5">
                            <i class="fa-solid fa-arrows-up-down-left-right text-yogya-red"></i> Bebas digeser:
                        </div>
                        <p>Klik & tahan (drag) QR Code langsung di preview sebelah kanan untuk menggeser ke posisi mana pun secara bebas.</p>
                    </div>
                </div>
            </div>

            <!-- Aksi -->
            <div class="space-y-2 pt-4 border-t border-gray-100">
                <button type="button" id="generate-btn"
                        class="w-full bg-yogya-red hover:bg-yogya-reddark text-white px-4 py-2.5 rounded-md font-semibold text-sm transition-colors flex items-center justify-center gap-2">
                    <i class="fa-solid fa-eye"></i>
                    <span>Buat preview</span>
                </button>
                <button type="button" id="print-btn" onclick="triggerPrint()"
                        class="hidden w-full bg-yogya-green hover:bg-yogya-greendark text-white px-4 py-2.5 rounded-md font-semibold text-sm transition-colors flex items-center justify-center gap-2">
                    <i class="fa-solid fa-print"></i>
                    <span>Cetak semua sertifikat</span>
                </button>
                <button type="button" onclick="saveSettingsToDatabase()"
                        class="w-full bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 px-4 py-2 rounded-md font-semibold text-xs transition-colors flex items-center justify-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Simpan posisi & pengaturan</span>
                </button>
            </div>

            <!-- Langkah 6: Bagikan ke peserta -->
            <div class="space-y-2 pt-4 border-t border-gray-100">
                <div class="flex items-center justify-between gap-2">
                    <div class="text-sm font-semibold text-gray-800">6. Bagikan ke peserta</div>
                    <span class="text-xs text-gray-500">{{ count($shareList) }} peserta</span>
                </div>

                @if(!$selectedEvent->certificate_ready)
                    <p class="text-xs text-orange-800 bg-orange-50 border border-orange-200 rounded-md px-3 py-2">
                        Simpan desain atau pengaturan dulu, lalu muat ulang halaman. Setelah itu sertifikat bisa dikirim ke WhatsApp dan otomatis muncul di akun peserta.
                    </p>
                @elseif(count($shareList) === 0)
                    <p class="text-xs text-gray-500">Belum ada peserta untuk filter ini.</p>
                @else
                    <a href="{{ route('admin.certificates.zip', ['id' => $selectedEvent->id, 'filter' => $filter, 'cert_type' => $certType ?? 'all']) }}"
                       onclick="const s = this.querySelector('span'); const t = s.textContent; s.textContent = 'Menyiapkan ZIP, tunggu sebentar...'; setTimeout(() => s.textContent = t, 20000);"
                       class="w-full bg-white hover:bg-gray-50 text-gray-800 border border-gray-300 px-4 py-2 rounded-md font-semibold text-xs transition-colors flex items-center justify-center gap-2">
                        <i class="fa-solid fa-file-zipper text-yogya-green"></i>
                        <span>Unduh semua sertifikat {{ ($certType ?? 'all') === 'winner' ? 'JUARA ' : '' }}(ZIP, {{ count($shareList) }} PDF)</span>
                    </a>
                    <p class="text-[11px] text-gray-500">Isi ZIP: satu PDF per peserta, nama file sesuai nama peserta. Butuh beberapa detik per peserta.</p>
                    <p class="text-[11px] text-gray-500">Sertifikat juga otomatis muncul di menu Tiket Saya milik peserta yang login dengan email pendaftarannya.</p>
                    <div class="max-h-80 overflow-y-auto border border-gray-200 rounded-md divide-y divide-gray-100">
                        @foreach($shareList as $p)
                            <div class="flex items-center justify-between gap-2 px-3 py-2">
                                <div class="min-w-0">
                                    <div class="text-xs font-semibold text-gray-900 truncate flex items-center gap-1.5">
                                        <span class="truncate">{{ $p['name'] }}</span>
                                        @if(!empty($p['award_title']))
                                            <span class="inline-flex items-center gap-1 bg-amber-100 text-amber-900 px-1.5 py-0.5 rounded text-[10px] font-bold shrink-0">
                                                <i class="fa-solid fa-trophy text-[9px] text-amber-600"></i> {{ $p['award_title'] }}
                                            </span>
                                        @endif
                                    </div>
                                    <div class="text-[11px] text-gray-500 font-mono truncate">{{ $p['cert_number'] }}</div>
                                </div>
                                <div class="flex items-center gap-1 shrink-0">
                                    <a href="{{ $p['download_url'] }}" target="_blank" title="Unduh PDF"
                                       class="p-1.5 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50 transition-colors">
                                        <i class="fa-solid fa-file-pdf text-xs"></i>
                                    </a>
                                    @if($p['whatsapp_url'])
                                        <a href="{{ $p['whatsapp_url'] }}" target="_blank" title="Kirim ke WhatsApp peserta"
                                           class="inline-flex items-center gap-1 px-2 py-1.5 rounded-md bg-yogya-green hover:bg-yogya-greendark text-white text-[11px] font-semibold transition-colors">
                                            <i class="fa-brands fa-whatsapp"></i> Kirim
                                        </a>
                                    @else
                                        <span class="text-[11px] text-gray-400 px-1">Tanpa no. WA</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @else
            <div class="py-8 text-center text-gray-500">
                <p class="text-sm">Pilih event di atas untuk mulai mencetak sertifikat.</p>
            </div>
        @endif
    </div>

    <!-- KOLOM KANAN: PREVIEW DENGAN KONTROL ZOOM -->
    <div class="hub-preview">
        <div class="no-print bg-white border border-gray-200 rounded-md px-3 py-2 mb-2 flex flex-wrap items-center justify-between gap-2 shadow-sm">
            <div class="flex items-center gap-2">
                <span class="text-xs font-bold text-gray-800 flex items-center gap-1.5">
                    <i class="fa-solid fa-eye text-yogya-red"></i> Preview
                </span>
                <span class="text-[11px] text-gray-500 hidden sm:inline">(QR bisa di-drag)</span>
            </div>
            <!-- Zoom controls -->
            <div class="flex items-center gap-1">
                <button type="button" onclick="changeZoom(-0.05)" title="Perkecil (-)"
                        class="w-7 h-7 flex items-center justify-center rounded border border-gray-300 text-gray-700 hover:bg-gray-100 text-xs transition-colors">
                    <i class="fa-solid fa-minus text-[10px]"></i>
                </button>
                <span id="zoom-level-text" class="font-mono text-xs font-semibold px-1 text-gray-800 min-w-[38px] text-center">34%</span>
                <button type="button" onclick="changeZoom(0.05)" title="Perbesar (+)"
                        class="w-7 h-7 flex items-center justify-center rounded border border-gray-300 text-gray-700 hover:bg-gray-100 text-xs transition-colors">
                    <i class="fa-solid fa-plus text-[10px]"></i>
                </button>
                <button type="button" onclick="setZoomPreset(0.34)" title="Pas di panel"
                        class="px-2 py-1 rounded border border-gray-300 text-gray-700 hover:bg-gray-100 text-[11px] font-semibold transition-colors">
                    Pas
                </button>
                <button type="button" onclick="setZoomPreset(0.65)" title="Ukuran 65%"
                        class="px-2 py-1 rounded border border-gray-300 text-gray-700 hover:bg-gray-100 text-[11px] font-semibold transition-colors">
                    65%
                </button>
                <button type="button" onclick="setZoomPreset(1.0)" title="Ukuran asli 100%"
                        class="px-2 py-1 rounded border border-gray-300 text-gray-700 hover:bg-gray-100 text-[11px] font-semibold transition-colors">
                    100%
                </button>
            </div>
        </div>

        <div class="cert-zoom-scroll-box">
            <div class="cert-zoom-wrapper">
                <div id="certificate-container">
                    <!-- Halaman A4 akan dibuat di sini -->
                </div>
            </div>
        </div>
    </div>

</div>
@endsection


@push('scripts')
<!-- Load Local QRCode.js Library -->
<script src="{{ asset('js/qrcode.min.js') }}"></script>

<script>
    const certType = '{{ $certType ?? "all" }}';
    const allAwardTemplates = {!! json_encode($awardTemplates ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) !!};
    const savedTemplateUrl = '{{ (($certType ?? "all") === "winner" && $selectedEvent && $selectedEvent->certificate_winner_template_path) ? $selectedEvent->winner_template_src : ($selectedEvent && $selectedEvent->template_src ? $selectedEvent->template_src : "") }}';
    let bgImageData = savedTemplateUrl;
    let currentCategory = 'regular';
    const selectedEventId = '{{ $selectedEvent ? $selectedEvent->id : "" }}';
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // Participant authentic certificate records from backend
    const participantsData = {!! $participantsDataJson ?? '[]' !!};

    function onTemplateCategoryChange(cat) {
        currentCategory = cat;
        const info = allAwardTemplates[cat] || { label: cat, src: null };
        const thumbImg = document.getElementById('template-thumb-img');
        const thumbEmpty = document.getElementById('template-thumb-empty');
        const statusText = document.getElementById('template-status-text');
        const statusIcon = document.getElementById('template-status-icon');
        const btnSaveText = document.getElementById('btn-save-template-text');

        if (btnSaveText) {
            btnSaveText.textContent = `Simpan Gambar JPG untuk ${info.label}`;
        }

        if (info.src) {
            if (thumbImg) {
                thumbImg.src = info.src;
                thumbImg.classList.remove('hidden');
            }
            if (thumbEmpty) thumbEmpty.classList.add('hidden');
            if (statusText) statusText.innerHTML = `<span class="font-semibold text-green-700">${info.label}</span>: File JPG sudah tersimpan`;
            if (statusIcon) statusIcon.className = 'fa-solid fa-circle-check text-green-600';
        } else {
            const fallbackSrc = allAwardTemplates['regular']?.src || '';
            if (thumbImg) {
                if (fallbackSrc) {
                    thumbImg.src = fallbackSrc;
                    thumbImg.classList.remove('hidden');
                } else {
                    thumbImg.classList.add('hidden');
                }
            }
            if (thumbEmpty && !fallbackSrc) thumbEmpty.classList.remove('hidden');
            if (statusText) statusText.innerHTML = `<span class="font-semibold text-amber-700">${info.label}</span>: Belum ada JPG (pakai template peserta)`;
            if (statusIcon) statusIcon.className = 'fa-solid fa-circle-info text-amber-500';
        }
    }

    function useActiveCategoryTemplate() {
        const info = allAwardTemplates[currentCategory];
        const src = info?.src || allAwardTemplates['regular']?.src;
        if (src) {
            bgImageData = src;
            const pages = document.querySelectorAll('.cert-page');
            pages.forEach(p => p.style.backgroundImage = `url('${bgImageData}')`);
        }
    }

    // Realtime Uppercase Textarea formatting
    const namesInput = document.getElementById('names-input');
    if (namesInput) {
        namesInput.addEventListener('input', function() {
            const count = this.value.split('\n').filter(n => n.trim() !== '').length;
            const badge = document.getElementById('names-count-badge');
            if (badge) badge.textContent = count;
        });
    }

    function forceUppercaseNames() {
        if (!namesInput) return;
        namesInput.value = namesInput.value.toUpperCase();
    }

    // Handle Local Background Upload
    const bgInput = document.getElementById('bg-input');
    if (bgInput) {
        bgInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    bgImageData = event.target.result;
                    
                    const thumbImg = document.getElementById('template-thumb-img');
                    const thumbEmpty = document.getElementById('template-thumb-empty');
                    if (thumbImg && thumbEmpty) {
                        thumbImg.src = bgImageData;
                        thumbImg.classList.remove('hidden');
                        thumbEmpty.classList.add('hidden');
                    }

                    const pages = document.querySelectorAll('.cert-page');
                    pages.forEach(p => p.style.backgroundImage = `url('${bgImageData}')`);
                };
                reader.readAsDataURL(file);
            }
        });
    }

    function useSavedTemplate() {
        if (savedTemplateUrl) {
            bgImageData = savedTemplateUrl;
            const thumbImg = document.getElementById('template-thumb-img');
            const thumbEmpty = document.getElementById('template-thumb-empty');
            if (thumbImg && thumbEmpty) {
                thumbImg.src = savedTemplateUrl;
                thumbImg.classList.remove('hidden');
                thumbEmpty.classList.add('hidden');
            }
            const pages = document.querySelectorAll('.cert-page');
            pages.forEach(p => p.style.backgroundImage = `url('${bgImageData}')`);
            if (bgInput) bgInput.value = '';
        }
    }

    // Slider Posisi Nama Realtime
    const topSlider = document.getElementById('top-slider');
    if (topSlider) {
        topSlider.addEventListener('input', function(e) {
            document.getElementById('slider-val').textContent = e.target.value + '%';
            const nameElements = document.querySelectorAll('.name-text');
            nameElements.forEach(el => el.style.top = e.target.value + '%');
        });
    }

    // Slider Ukuran Font Nama Realtime
    const sizeSlider = document.getElementById('size-slider');
    if (sizeSlider) {
        sizeSlider.addEventListener('input', function(e) {
            document.getElementById('size-val').textContent = e.target.value + 'pt';
            const nameElements = document.querySelectorAll('.name-text');
            nameElements.forEach(el => el.style.fontSize = e.target.value + 'pt');
        });
    }

    // QR Size Slider
    const qrSizeSlider = document.getElementById('qr-size-slider');
    if (qrSizeSlider) {
        let qrSizeDebounce = null;
        qrSizeSlider.addEventListener('input', function(e) {
            document.getElementById('qr-size-val').textContent = e.target.value + 'px';
            // Debounce re-render: regenerate preview setelah user selesai geser slider
            clearTimeout(qrSizeDebounce);
            qrSizeDebounce = setTimeout(function() {
                const container = document.getElementById('certificate-container');
                if (container && container.children.length > 0) {
                    generateCertificates();
                }
            }, 350);
        });
    }

    // Toggle QR Visibility (show/hide)
    function toggleQRVisibility(checkbox) {
        const isVisible = checkbox.checked;
        const label = document.getElementById('qr-toggle-label');
        if (label) {
            label.textContent = isVisible ? 'Tampil' : 'Disembunyikan';
            label.className = isVisible ? 'text-yogya-green' : 'text-gray-400';
        }
        document.querySelectorAll('.qr-block').forEach(function(b) {
            b.style.display = isVisible ? '' : 'none';
        });
    }

    // Zoom Preview Controls
    let currentZoom = window.innerWidth <= 640 ? 0.28 : 0.34;

    function updateZoomDisplay() {
        const zoomText = document.getElementById('zoom-level-text');
        if (zoomText) zoomText.textContent = Math.round(currentZoom * 100) + '%';
        const wrapper = document.querySelector('.cert-zoom-wrapper');
        if (wrapper) {
            wrapper.style.setProperty('--preview-zoom', currentZoom);
            wrapper.style.zoom = currentZoom;
        }
    }

    function changeZoom(delta) {
        currentZoom = Math.max(0.2, Math.min(1.5, Math.round((currentZoom + delta) * 100) / 100));
        updateZoomDisplay();
    }

    function setZoomPreset(val) {
        currentZoom = val;
        updateZoomDisplay();
    }

    // Slider Posisi Horizontal QR Realtime
    const qrLeftSlider = document.getElementById('qr-left-slider');
    if (qrLeftSlider) {
        qrLeftSlider.addEventListener('input', function(e) {
            applyQrPosition(e.target.value, qrTopSlider ? qrTopSlider.value : 83.5, 'custom');
        });
    }

    // Slider Posisi Vertikal QR Realtime
    const qrTopSlider = document.getElementById('qr-top-slider');
    if (qrTopSlider) {
        qrTopSlider.addEventListener('input', function(e) {
            applyQrPosition(qrLeftSlider ? qrLeftSlider.value : 50, e.target.value, 'custom');
        });
    }

    // Terapkan posisi QR ke semua preview & sinkronkan slider / dropdown
    function applyQrPosition(leftPct, topPct, preset = 'custom') {
        const leftVal = Number(leftPct).toFixed(1);
        const topVal = Number(topPct).toFixed(1);

        const qrBlocks = document.querySelectorAll('.qr-block');
        qrBlocks.forEach(b => {
            b.style.left = leftVal + '%';
            b.style.top = topVal + '%';
            b.style.right = 'auto';
            b.style.transform = 'translate(-50%, -50%)';
        });

        const qrPosSelect = document.getElementById('qr-pos-select');
        if (qrPosSelect && preset) {
            qrPosSelect.value = preset;
        }

        const leftSlider = document.getElementById('qr-left-slider');
        const leftValEl = document.getElementById('qr-left-val');
        if (leftSlider && leftSlider.value !== leftVal) leftSlider.value = leftVal;
        if (leftValEl) leftValEl.textContent = leftVal + '%';

        const topSliderEl = document.getElementById('qr-top-slider');
        const topValEl = document.getElementById('qr-top-val');
        if (topSliderEl && topSliderEl.value !== topVal) topSliderEl.value = topVal;
        if (topValEl) topValEl.textContent = topVal + '%';
    }

    // Update QR Position dari Preset
    function updateQRPositionPreset(preset) {
        if (preset === 'bottom_center') {
            applyQrPosition(50.0, 83.5, 'bottom_center');
        } else if (preset === 'bottom_left') {
            applyQrPosition(14.0, 83.5, 'bottom_left');
        } else if (preset === 'bottom_right') {
            applyQrPosition(86.0, 83.5, 'bottom_right');
        } else if (preset === 'custom') {
            const left = qrLeftSlider ? qrLeftSlider.value : 50.0;
            const top = qrTopSlider ? qrTopSlider.value : 83.5;
            applyQrPosition(left, top, 'custom');
        }
    }

    // Drag & Drop Listener untuk QR Block
    function attachQrDragListeners(qrBlock, page) {
        let isDragging = false;

        qrBlock.addEventListener('pointerdown', function(e) {
            if (e.button !== undefined && e.button !== 0) return;
            isDragging = true;
            qrBlock.classList.add('is-dragging');
            try { qrBlock.setPointerCapture(e.pointerId); } catch (_) {}
            e.preventDefault();
            e.stopPropagation();
        });

        qrBlock.addEventListener('pointermove', function(e) {
            if (!isDragging) return;
            e.preventDefault();

            const pageRect = page.getBoundingClientRect();
            if (!pageRect.width || !pageRect.height) return;

            // Hitung persentase posisi mouse terhadap halaman sertifikat
            let leftPercent = ((e.clientX - pageRect.left) / pageRect.width) * 100;
            let topPercent = ((e.clientY - pageRect.top) / pageRect.height) * 100;

            leftPercent = Math.max(3, Math.min(97, leftPercent));
            topPercent = Math.max(5, Math.min(95, topPercent));

            applyQrPosition(leftPercent, topPercent, 'custom');
        });

        function stopDrag(e) {
            if (!isDragging) return;
            isDragging = false;
            qrBlock.classList.remove('is-dragging');
            try { qrBlock.releasePointerCapture(e.pointerId); } catch (_) {}
        }

        qrBlock.addEventListener('pointerup', stopDrag);
        qrBlock.addEventListener('pointercancel', stopDrag);
    }

    // Generate Preview
    const generateBtn = document.getElementById('generate-btn');
    if (generateBtn) {
        generateBtn.addEventListener('click', generateCertificates);
    }

    function generateCertificates() {
        if (!namesInput) return;
        const namesText = namesInput.value.trim();
        const container = document.getElementById('certificate-container');
        container.innerHTML = '';

        if (!bgImageData) {
            showConfirmModal({
                title: 'Desain Sertifikat Belum Diunggah',
                message: 'Harap upload gambar desain sertifikat kosongan (PNG/JPG) atau gunakan template tersimpan terlebih dahulu.',
                type: 'warning',
                icon: 'fa-solid fa-image',
                confirmText: 'Mengerti',
                cancelText: 'Tutup'
            });
            return;
        }

        if (!namesText) {
            showConfirmModal({
                title: 'Daftar Nama Kosong',
                message: 'Tidak ada daftar nama peserta yang ditemukan. Pastikan ada nama peserta di kolom daftar nama.',
                type: 'warning',
                icon: 'fa-solid fa-user-xmark',
                confirmText: 'Mengerti',
                cancelText: 'Tutup'
            });
            return;
        }

        const names = namesText.split('\n').filter(n => n.trim() !== '');
        const currentTop = topSlider ? topSlider.value + '%' : '52.8%';
        const currentSize = sizeSlider ? sizeSlider.value + 'pt' : '32pt';
        
        const showQR = document.getElementById('show-qr-toggle') ? document.getElementById('show-qr-toggle').checked : true;
        const qrPositionPreset = document.getElementById('qr-pos-select') ? document.getElementById('qr-pos-select').value : 'bottom_center';
        const qrTop = qrTopSlider ? qrTopSlider.value + '%' : '83.5%';
        const qrLeft = qrLeftSlider ? qrLeftSlider.value + '%' : '50%';
        const qrSize = qrSizeSlider ? parseInt(qrSizeSlider.value) : 75;

        names.forEach((name, idx) => {
            const page = document.createElement('div');
            page.className = 'cert-page';

            // Background Image: masing-masing juara memakai file JPG sesuai gelarnya
            const pObj = participantsData[idx];
            let certBg = (pObj && pObj.bg_image) ? pObj.bg_image : bgImageData;
            if (!certBg && bgImageData) certBg = bgImageData;
            if (certBg) {
                page.style.backgroundImage = `url('${certBg}')`;
            }

            // 1. Participant Name Element
            const nameDiv = document.createElement('div');
            nameDiv.className = 'name-text';
            nameDiv.style.top = currentTop;
            nameDiv.style.fontSize = currentSize;
            nameDiv.textContent = name.trim().toUpperCase();
            page.appendChild(nameDiv);

            // 2. Authentic QR Code & Verification Number Block
            if (showQR) {
                let certNumber = 'YKR-CERT-{{ date("Y") }}-' + String(idx + 1).padStart(5, '0');
                let verifyUrl = '{{ url("/check-certificate?q=") }}' + encodeURIComponent(name.trim());

                if (participantsData[idx]) {
                    certNumber = participantsData[idx].cert_number || certNumber;
                    verifyUrl = participantsData[idx].verify_url || verifyUrl;
                }

                const qrBlock = document.createElement('div');
                qrBlock.className = 'qr-block';
                qrBlock.title = 'Klik & tahan (drag) untuk memindahkan QR Code secara bebas';
                qrBlock.style.top = qrTop;
                qrBlock.style.left = qrLeft;
                qrBlock.style.right = 'auto';
                qrBlock.style.transform = 'translate(-50%, -50%)';

                // Pasang event listener drag pada QR block
                attachQrDragListeners(qrBlock, page);

                // QR Container Inner Badge
                const qrBoxInner = document.createElement('div');
                qrBoxInner.className = 'qr-box-inner';

                // Realtime QR Generator
                try {
                    new QRCode(qrBoxInner, {
                        text: verifyUrl,
                        width: qrSize,
                        height: qrSize,
                        colorDark: "#111827",
                        colorLight: "#ffffff",
                        correctLevel: QRCode.CorrectLevel.M
                    });

                    // Cegah bug duplikasi qrcodejs (canvas + img aktif bersamaan):
                    const qrCanvas = qrBoxInner.querySelector('canvas');
                    const qrImg = qrBoxInner.querySelector('img');
                    if (qrImg) {
                        qrImg.onload = function() {
                            if (qrCanvas) qrCanvas.style.display = 'none';
                            qrImg.style.display = 'block';
                        };
                        if (qrImg.getAttribute('src')) {
                            if (qrCanvas) qrCanvas.style.display = 'none';
                            qrImg.style.display = 'block';
                        }
                    }
                    setTimeout(() => {
                        const c = qrBoxInner.querySelector('canvas');
                        const m = qrBoxInner.querySelector('img');
                        if (m && m.src && m.src.length > 50) {
                            if (c) c.style.display = 'none';
                            m.style.display = 'block';
                        } else if (c) {
                            c.style.display = 'block';
                            if (m) m.style.display = 'none';
                        }
                    }, 40);
                } catch (e) {
                    console.error("QR Code generation error:", e);
                }

                // Certificate Number Label
                const certNumDiv = document.createElement('div');
                certNumDiv.className = 'qr-cert-number';
                certNumDiv.textContent = 'NO. REG: ' + certNumber;

                // Authentic Badge Subtext
                const subtextDiv = document.createElement('div');
                subtextDiv.className = 'qr-subtext';
                subtextDiv.textContent = 'SCAN VERIFIKASI KEASLIAN';

                qrBlock.appendChild(qrBoxInner);
                qrBlock.appendChild(certNumDiv);
                qrBlock.appendChild(subtextDiv);

                page.appendChild(qrBlock);
            }

            container.appendChild(page);
        });

        // Show Print Buttons
        const printBtn = document.getElementById('print-btn');
        const printBtnTop = document.getElementById('btn-print-top');
        if (printBtn) printBtn.classList.remove('hidden');
        if (printBtnTop) printBtnTop.classList.remove('hidden');

        // Smooth scroll to preview
        container.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    // Print Trigger
    function triggerPrint() {
        // Pastikan duplikat canvas dibersihkan sebelum print dialog browser muncul
        document.querySelectorAll('.qr-box-inner').forEach(box => {
            const c = box.querySelector('canvas');
            const m = box.querySelector('img');
            if (m && m.src && m.src.length > 50) {
                if (c) c.style.display = 'none';
                m.style.display = 'block';
            }
        });

        const pages = document.querySelectorAll('.cert-page');
        if (!pages.length) {
            generateCertificates();
            setTimeout(() => {
                window.print();
            }, 400);
        } else {
            window.print();
        }
    }

    // Pastikan zoom inline direset ke 1 sebelum cetak dan dikembalikan setelah cetak
    window.addEventListener('beforeprint', function() {
        const wrapper = document.querySelector('.cert-zoom-wrapper');
        if (wrapper) {
            wrapper.dataset.savedZoom = wrapper.style.zoom || '';
            wrapper.style.zoom = '1';
        }
    });

    window.addEventListener('afterprint', function() {
        const wrapper = document.querySelector('.cert-zoom-wrapper');
        if (wrapper && wrapper.dataset.savedZoom !== undefined) {
            wrapper.style.zoom = wrapper.dataset.savedZoom;
        }
    });

    // Save Template to Database via Fetch
    function saveTemplateToDatabase() {
        if (!selectedEventId) return;
        const file = bgInput && bgInput.files ? bgInput.files[0] : null;

        if (!file) {
            showConfirmModal({
                title: 'Pilih File Template JPG',
                message: 'Silakan pilih file gambar JPG desain sertifikat terlebih dahulu melalui tombol Choose File.',
                type: 'warning',
                icon: 'fa-solid fa-cloud-arrow-up',
                confirmText: 'Paham',
                cancelText: 'Tutup'
            });
            return;
        }

        const formData = new FormData();
        formData.append('template_image', file);
        formData.append('template_category', currentCategory);
        formData.append('_token', csrfToken);

        const btn = document.getElementById('btn-save-template-db');
        const originalHtml = btn.innerHTML;
        btn.innerHTML = '<i class="fa-solid fa-spinner animate-spin"></i> <span>Menyimpan JPG...</span>';
        btn.disabled = true;

        fetch(`{{ url('admin/certificates') }}/${selectedEventId}/template`, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            btn.innerHTML = originalHtml;
            btn.disabled = false;
            if (data.success) {
                if (!allAwardTemplates[currentCategory]) {
                    allAwardTemplates[currentCategory] = { label: currentCategory, src: null };
                }
                allAwardTemplates[currentCategory].src = data.image_url;
                onTemplateCategoryChange(currentCategory);

                // Update participants bg_image in memory
                participantsData.forEach(p => {
                    if (currentCategory === 'regular' && (!p.award_title || p.award_title === '')) {
                        p.bg_image = data.image_url;
                    } else if (p.award_title && p.award_title.toLowerCase() === currentCategory.toLowerCase()) {
                        p.bg_image = data.image_url;
                    }
                });

                if (namesInput && namesInput.value.trim().length > 0) {
                    generateCertificates();
                }

                showConfirmModal({
                    title: 'Template JPG Berhasil Disimpan!',
                    message: data.message,
                    type: 'success',
                    icon: 'fa-solid fa-circle-check',
                    confirmText: 'Selesai',
                    cancelText: 'Tutup'
                });
            } else {
                alert(data.message || 'Gagal menyimpan template');
            }
        })
        .catch(err => {
            btn.innerHTML = originalHtml;
            btn.disabled = false;
            console.error(err);
            alert('Terjadi kesalahan saat mengunggah template.');
        });
    }

    // Save Settings (Name pos, Font size, QR settings) to Database via Fetch
    function saveSettingsToDatabase() {
        if (!selectedEventId) return;

        const showQR = document.getElementById('show-qr-toggle') ? (document.getElementById('show-qr-toggle').checked ? 1 : 0) : 1;
        const qrPosition = document.getElementById('qr-pos-select') ? document.getElementById('qr-pos-select').value : 'bottom_center';
        const qrSize = qrSizeSlider ? qrSizeSlider.value : 75;
        const qrTop = qrTopSlider ? qrTopSlider.value : 83.5;
        const qrLeft = qrLeftSlider ? qrLeftSlider.value : 50.0;

        const formData = new FormData();
        formData.append('_token', csrfToken);
        formData.append('top_pos', topSlider ? topSlider.value : 52.8);
        formData.append('font_size', sizeSlider ? sizeSlider.value : 32);
        formData.append('template_category', currentCategory);
        formData.append('show_qr', showQR);
        formData.append('qr_position', qrPosition);
        formData.append('qr_size', qrSize);
        formData.append('qr_top_pos', qrTop);
        formData.append('qr_left_pos', qrLeft);

        if (bgInput && bgInput.files && bgInput.files[0]) {
            formData.append('template_image', bgInput.files[0]);
        }

        fetch(`{{ url('admin/certificates') }}/${selectedEventId}/settings`, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                showConfirmModal({
                    title: 'Pengaturan Disimpan!',
                    message: `Pengaturan posisi teks nama (<strong>${data.top_pos}%</strong>), ukuran font (<strong>${data.font_size}pt</strong>), dan posisi QR Code (<strong>X: ${data.qr_left_pos ?? 'Preset'}%, Y: ${data.qr_top_pos}%</strong>) berhasil disimpan ke database.`,
                    type: 'success',
                    icon: 'fa-solid fa-circle-check',
                    confirmText: 'Selesai',
                    cancelText: 'OK'
                });
            } else {
                alert(data.message || 'Gagal menyimpan setelan.');
            }
        })
        .catch(err => {
            console.error(err);
            alert('Terjadi kesalahan saat menyimpan pengaturan ke database.');
        });
    }

    // Otomatis buat preview saat halaman dimuat jika template dan nama tersedia
    document.addEventListener('DOMContentLoaded', function() {
        if (allAwardTemplates && currentCategory) {
            onTemplateCategoryChange(currentCategory);
        }
        if (bgImageData && namesInput && namesInput.value.trim().length > 0) {
            generateCertificates();
        }
    });
</script>
@endpush
