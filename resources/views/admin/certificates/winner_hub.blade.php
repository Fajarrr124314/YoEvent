@extends('layouts.admin')

@section('title', 'Sertifikat Juara & Pemenang Lomba - Admin Yogya Grand Karawang')
@section('page_title', 'Sertifikat Juara & Pemenang Lomba')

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
    .cert-zoom-wrapper {
        zoom: var(--preview-zoom, 0.34);
        transform-origin: top center;
        display: flex;
        flex-direction: column;
        align-items: center;
        margin: 0 auto;
        width: 297mm;
        box-sizing: border-box;
    }

    /* Firefox fallback: gunakan transform jika browser tidak mendukung zoom CSS */
    @supports not (zoom: 1) {
        .cert-zoom-wrapper {
            transform: scale(var(--preview-zoom, 0.34));
            margin-bottom: calc(-210mm * (1 - var(--preview-zoom, 0.34)));
        }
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

    <!-- KOLOM KIRI: KONTROL KHUSUS SERTIFIKAT JUARA -->
    <div class="no-print bg-white rounded-lg p-5 border border-gray-200 space-y-5 min-w-0">

        <!-- Judul & Tombol Cetak Cepat -->
        <div class="flex items-start justify-between gap-3 pb-4 border-b border-gray-100">
            <div>
                <div class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-amber-50 text-amber-900 border border-amber-200 rounded-md text-xs font-bold mb-1.5">
                    <i class="fa-solid fa-trophy text-amber-600"></i>
                    <span>KHUSUS PEMENANG LOMBA</span>
                </div>
                <h1 class="text-lg font-bold text-gray-900">Sertifikat Juara</h1>
                <p class="text-xs text-gray-500 mt-0.5">Cetak sertifikat dengan file gambar JPG desain juara (A4 Landscape).</p>
            </div>
            @if($participantCount > 0)
                <button type="button" id="btn-print-top" onclick="triggerPrint()"
                        class="shrink-0 bg-amber-600 hover:bg-amber-700 text-white px-3 py-2 rounded-md font-semibold text-xs transition-colors flex items-center gap-2">
                    <i class="fa-solid fa-print"></i>
                    <span>Cetak Semua Juara</span>
                </button>
            @endif
        </div>

        <!-- Langkah 1: Pilih Event -->
        <div class="space-y-2">
            <div class="text-sm font-semibold text-gray-800">1. Pilih Acara / Lomba</div>
            <form id="event-select-form" action="{{ route('admin.certificates.winner_hub') }}" method="GET" class="space-y-2">
                <select name="event_id" onchange="this.form.submit()"
                        class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-sm text-gray-800 focus:outline-none focus:border-amber-600">
                    <option value="">-- Pilih event lomba --</option>
                    @foreach($events as $ev)
                        <option value="{{ $ev->id }}" {{ ($selectedEvent && $selectedEvent->id === $ev->id) ? 'selected' : '' }}>
                            {{ !empty($ev->archived_at) ? '[Arsip] ' : '' }}{{ $ev->title }} ({{ $ev->formatted_date }})
                        </option>
                    @endforeach
                </select>
            </form>
        </div>

        @if($selectedEvent)
            <!-- Status Pemenang Terdeteksi -->
            <div class="p-3 bg-amber-50/70 border border-amber-200 rounded-md space-y-2">
                <div class="flex items-center justify-between text-xs">
                    <span class="font-bold text-amber-900 flex items-center gap-1.5">
                        <i class="fa-solid fa-trophy text-amber-600"></i>
                        {{ $participantCount }} Pemenang di {{ $selectedEvent->title }}
                    </span>
                    <a href="{{ route('admin.registrations.index', ['event_id' => $selectedEvent->id]) }}"
                       class="text-xs font-semibold text-amber-800 hover:text-amber-900 underline flex items-center gap-1">
                        <span>Kelola Juara di Wadah Peserta</span>
                        <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                    </a>
                </div>

                @if($participantCount === 0)
                    <div class="text-xs text-amber-800 bg-white/70 p-2.5 rounded border border-amber-200/60 leading-relaxed">
                        Belum ada peserta yang ditentukan sebagai pemenang di acara ini.
                        Silakan buka <a href="{{ route('admin.registrations.index', ['event_id' => $selectedEvent->id]) }}" class="font-bold underline">Wadah Peserta</a>, lalu klik tombol piala emas <strong>"Tentukan Juara"</strong> pada peserta yang memenangkan lomba.
                    </div>
                @endif
            </div>

            <!-- Langkah 2: Upload File Gambar JPG untuk Masing-masing Juara -->
            @if($participantCount > 0)
                <div class="space-y-3 pt-3 border-t border-gray-100">
                    <div class="flex items-center justify-between gap-2">
                        <div class="text-sm font-semibold text-gray-800">2. Gambar JPG Desain Juara</div>
                    </div>

                    <div class="p-2.5 bg-blue-50 border border-blue-200 rounded-md text-[11px] text-blue-900 leading-relaxed flex items-start gap-2">
                        <i class="fa-solid fa-circle-info text-blue-600 shrink-0 mt-0.5"></i>
                        <div>
                            Desain sertifikat berupa <strong>file gambar JPG yang sudah ada tulisan Juara dari tim grafis</strong>. Sistem langsung menempelkan Nama Pemenang & QR Code di atas gambar tersebut.
                        </div>
                    </div>

                    <!-- List Kartu Pemenang & Upload JPG-nya -->
                    <div class="space-y-2.5">
                        @php
                            // Ambil daftar gelar unik yang ada di pemenang event ini
                            $uniqueAwards = $winners->pluck('award_title')->unique()->filter()->values();
                        @endphp

                        @foreach($uniqueAwards as $award)
                            @php
                                $templateSrc = $selectedEvent->getAwardTemplateSrc($award);
                                $hasSpecificJpg = !empty($selectedEvent->certificate_award_templates[$award]);
                                $winnerNames = $winners->where('award_title', $award)->map(fn($w) => $w->participant->name)->implode(', ');
                            @endphp
                            <div class="p-3 bg-gray-50 border border-gray-200 rounded-lg space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-1.5">
                                        <i class="fa-solid fa-trophy text-amber-500"></i>
                                        <span class="font-bold text-xs text-gray-900">{{ strtoupper($award) }}</span>
                                    </div>
                                    @if($hasSpecificJpg)
                                        <span class="inline-flex items-center gap-1 text-[10px] bg-green-100 text-green-800 font-semibold px-2 py-0.5 rounded">
                                            <i class="fa-solid fa-circle-check text-[9px]"></i> JPG Terpasang
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-[10px] bg-amber-100 text-amber-800 font-medium px-2 py-0.5 rounded">
                                            Memakai Template Utama
                                        </span>
                                    @endif
                                </div>

                                <div class="text-[11px] text-gray-600 truncate" title="{{ $winnerNames }}">
                                    Pemenang: <span class="font-medium text-gray-900">{{ $winnerNames }}</span>
                                </div>

                                <form onsubmit="uploadSingleAwardJpg(event, '{{ $award }}')" class="flex items-center gap-2 pt-1">
                                    <input type="file" id="jpg-input-{{ Str::slug($award) }}" accept="image/jpeg,image/png,image/webp" required
                                           class="flex-1 min-w-0 text-[11px] text-gray-700 file:mr-2 file:py-1 file:px-2.5 file:rounded file:border-0 file:text-[11px] file:font-semibold file:bg-gray-200 file:text-gray-800 hover:file:bg-gray-300">
                                    <button type="submit" id="btn-upload-{{ Str::slug($award) }}"
                                            class="shrink-0 bg-amber-600 hover:bg-amber-700 text-white px-2.5 py-1 rounded text-xs font-semibold transition-colors flex items-center gap-1.5">
                                        <i class="fa-solid fa-upload"></i>
                                        <span>Simpan JPG</span>
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Langkah 3: Posisi Nama Juara -->
                <div class="space-y-4 pt-4 border-t border-gray-100">
                    <div class="text-sm font-semibold text-gray-800">3. Posisi & ukuran nama pemenang</div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="text-xs font-medium text-gray-700">Posisi vertikal nama</label>
                            <span id="slider-val" class="font-mono text-xs font-semibold text-amber-700">{{ $selectedEvent->certificate_top_pos ?? '52.8' }}%</span>
                        </div>
                        <input type="range" id="top-slider" min="30" max="85" step="0.1"
                               value="{{ $selectedEvent->certificate_top_pos ?? '52.8' }}"
                               class="w-full accent-amber-600 cursor-pointer">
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

                <!-- Langkah 4: QR Code & Pengaturan -->
                <div class="space-y-4 pt-4 border-t border-gray-100">
                    <div class="flex items-center justify-between gap-2">
                        <div class="text-sm font-semibold text-gray-800">4. QR code & nomor keaslian</div>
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
                                    class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-xs text-gray-800 focus:outline-none focus:border-amber-600">
                                <option value="bottom_center" {{ ($savedQrPos === 'bottom_center') ? 'selected' : '' }}>Bawah tengah (Preset)</option>
                                <option value="bottom_left" {{ ($savedQrPos === 'bottom_left') ? 'selected' : '' }}>Pojok kiri bawah (Preset)</option>
                                <option value="bottom_right" {{ ($savedQrPos === 'bottom_right') ? 'selected' : '' }}>Pojok kanan bawah (Preset)</option>
                                <option value="custom" {{ ($savedQrPos === 'custom') ? 'selected' : '' }}>Bebas / Geser Langsung (Drag)</option>
                            </select>
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="text-xs font-medium text-gray-700">Posisi Horizontal (X)</label>
                                <span id="qr-left-val" class="font-mono text-xs font-semibold text-gray-700">{{ $savedQrLeft }}%</span>
                            </div>
                            <input type="range" id="qr-left-slider" min="3" max="97" step="0.1" value="{{ $savedQrLeft }}"
                                   class="w-full accent-amber-600 cursor-pointer">
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="text-xs font-medium text-gray-700">Posisi Vertikal (Y)</label>
                                <span id="qr-top-val" class="font-mono text-xs font-semibold text-gray-700">{{ $savedQrTop }}%</span>
                            </div>
                            <input type="range" id="qr-top-slider" min="5" max="95" step="0.1" value="{{ $savedQrTop }}"
                                   class="w-full accent-amber-600 cursor-pointer">
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="text-xs font-medium text-gray-700">Ukuran QR Code</label>
                                <span id="qr-size-val" class="font-mono text-xs font-semibold text-gray-700">{{ $selectedEvent->certificate_qr_size ?? 75 }}px</span>
                            </div>
                            <input type="range" id="qr-size-slider" min="40" max="150" step="5"
                                   value="{{ $selectedEvent->certificate_qr_size ?? 75 }}"
                                   class="w-full accent-amber-600 cursor-pointer">
                        </div>
                    </div>

                    <button type="button" onclick="saveSettingsToDatabase()"
                            class="w-full bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 px-3 py-2 rounded-md text-xs font-semibold transition-colors flex items-center justify-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>Simpan Pengaturan Posisi ke Database</span>
                    </button>
                </div>

                <!-- Langkah 5: Cetak & Unduh ZIP -->
                <div class="space-y-2 pt-4 border-t border-gray-100">
                    <button type="button" onclick="triggerPrint()"
                            class="w-full bg-amber-600 hover:bg-amber-700 text-white px-3 py-2.5 rounded-md font-semibold text-sm transition-colors flex items-center justify-center gap-2 shadow-sm">
                        <i class="fa-solid fa-print"></i>
                        <span>Cetak Sertifikat Juara (A4 Landscape)</span>
                    </button>

                    <a href="{{ route('admin.certificates.winner_zip', $selectedEvent->id) }}"
                       class="w-full bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 px-3 py-2 rounded-md text-xs font-semibold transition-colors flex items-center justify-center gap-2">
                        <i class="fa-solid fa-file-zipper text-amber-600"></i>
                        <span>Unduh Semua Sertifikat Juara (.ZIP)</span>
                    </a>
                </div>
            @endif

        @else
            <div class="p-6 bg-gray-50 rounded-md border border-gray-200 text-center text-xs text-gray-500">
                Pilih salah satu event lomba di atas untuk mengelola dan mencetak sertifikat juara.
            </div>
        @endif

    </div>

    <!-- KOLOM KANAN: PRATINJAU LIVE A4 LANDSCAPE -->
    <div class="hub-preview min-w-0">
        <div class="flex items-center justify-between mb-2">
            <span class="text-xs font-semibold text-gray-700 flex items-center gap-1.5">
                <i class="fa-solid fa-eye text-amber-600"></i>
                <span>Pratinjau Sertifikat Juara (A4 Landscape 297x210mm)</span>
            </span>
            <div class="flex items-center gap-1.5 text-xs">
                <button type="button" onclick="changeZoom(-0.05)" class="px-2 py-1 bg-white border border-gray-300 rounded hover:bg-gray-50 font-bold" title="Perkecil">−</button>
                <span id="zoom-level-text" class="font-mono text-gray-600 w-12 text-center text-[11px]">34%</span>
                <button type="button" onclick="changeZoom(0.05)" class="px-2 py-1 bg-white border border-gray-300 rounded hover:bg-gray-50 font-bold" title="Perbesar">+</button>
                <button type="button" onclick="setZoomPreset(0.34)" class="px-2 py-1 bg-white border border-gray-300 rounded hover:bg-gray-50 text-[11px]">Reset</button>
            </div>
        </div>

        <div class="cert-zoom-scroll-box">
            <div class="cert-zoom-wrapper">
                <div id="certificate-container">
                    @if(!$selectedEvent)
                        <div class="p-8 text-center text-gray-400 text-xs">
                            Pilih event terlebih dahulu untuk melihat pratinjau sertifikat juara.
                        </div>
                    @elseif($participantCount === 0)
                        <div class="p-8 text-center text-gray-400 text-xs">
                            Belum ada pemenang yang ditentukan untuk acara ini.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="{{ asset('js/qrcode.min.js') }}"></script>
<script>
    const selectedEventId = '{{ $selectedEvent ? $selectedEvent->id : "" }}';
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const participantsData = {!! $participantsDataJson ?? '[]' !!};
    const defaultTemplateSrc = '{{ $selectedEvent && $selectedEvent->winner_template_src ? $selectedEvent->winner_template_src : ($selectedEvent && $selectedEvent->template_src ? $selectedEvent->template_src : "") }}';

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

    // Slider Posisi Nama
    const topSlider = document.getElementById('top-slider');
    if (topSlider) {
        topSlider.addEventListener('input', function(e) {
            document.getElementById('slider-val').textContent = e.target.value + '%';
            document.querySelectorAll('.name-text').forEach(el => el.style.top = e.target.value + '%');
        });
    }

    // Slider Ukuran Font Nama
    const sizeSlider = document.getElementById('size-slider');
    if (sizeSlider) {
        sizeSlider.addEventListener('input', function(e) {
            document.getElementById('size-val').textContent = e.target.value + 'pt';
            document.querySelectorAll('.name-text').forEach(el => el.style.fontSize = e.target.value + 'pt');
        });
    }

    // QR Size Slider
    const qrSizeSlider = document.getElementById('qr-size-slider');
    if (qrSizeSlider) {
        let qrDebounce = null;
        qrSizeSlider.addEventListener('input', function(e) {
            document.getElementById('qr-size-val').textContent = e.target.value + 'px';
            clearTimeout(qrDebounce);
            qrDebounce = setTimeout(function() {
                generateCertificates();
            }, 300);
        });
    }

    // Toggle QR Visibility
    function toggleQRVisibility(checkbox) {
        const isVisible = checkbox.checked;
        const label = document.getElementById('qr-toggle-label');
        if (label) {
            label.textContent = isVisible ? 'Tampil' : 'Disembunyikan';
            label.className = isVisible ? 'text-yogya-green' : 'text-gray-400';
        }
        document.querySelectorAll('.qr-block').forEach(b => b.style.display = isVisible ? '' : 'none');
    }

    // Slider Posisi Horizontal QR
    const qrLeftSlider = document.getElementById('qr-left-slider');
    if (qrLeftSlider) {
        qrLeftSlider.addEventListener('input', function(e) {
            applyQrPosition(e.target.value, qrTopSlider ? qrTopSlider.value : 83.5, 'custom');
        });
    }

    // Slider Posisi Vertikal QR
    const qrTopSlider = document.getElementById('qr-top-slider');
    if (qrTopSlider) {
        qrTopSlider.addEventListener('input', function(e) {
            applyQrPosition(qrLeftSlider ? qrLeftSlider.value : 50, e.target.value, 'custom');
        });
    }

    function applyQrPosition(leftPct, topPct, preset = 'custom') {
        const leftVal = Number(leftPct).toFixed(1);
        const topVal = Number(topPct).toFixed(1);

        document.querySelectorAll('.qr-block').forEach(b => {
            b.style.left = leftVal + '%';
            b.style.top = topVal + '%';
            b.style.right = 'auto';
            b.style.transform = 'translate(-50%, -50%)';
        });

        const qrPosSelect = document.getElementById('qr-pos-select');
        if (qrPosSelect && preset) qrPosSelect.value = preset;

        if (qrLeftSlider && qrLeftSlider.value !== leftVal) qrLeftSlider.value = leftVal;
        const leftValEl = document.getElementById('qr-left-val');
        if (leftValEl) leftValEl.textContent = leftVal + '%';

        if (qrTopSlider && qrTopSlider.value !== topVal) qrTopSlider.value = topVal;
        const topValEl = document.getElementById('qr-top-val');
        if (topValEl) topValEl.textContent = topVal + '%';
    }

    function updateQRPositionPreset(preset) {
        if (preset === 'bottom_center') applyQrPosition(50.0, 83.5, 'bottom_center');
        else if (preset === 'bottom_left') applyQrPosition(14.0, 83.5, 'bottom_left');
        else if (preset === 'bottom_right') applyQrPosition(86.0, 83.5, 'bottom_right');
    }

    // Drag Listener untuk QR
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

    // Generate Pratinjau Sertifikat Juara
    function generateCertificates() {
        const container = document.getElementById('certificate-container');
        if (!container || !participantsData || !participantsData.length) return;
        container.innerHTML = '';

        const currentTop = topSlider ? topSlider.value + '%' : '52.8%';
        const currentSize = sizeSlider ? sizeSlider.value + 'pt' : '32pt';
        const showQR = document.getElementById('show-qr-toggle') ? document.getElementById('show-qr-toggle').checked : true;
        const qrTop = qrTopSlider ? qrTopSlider.value + '%' : '83.5%';
        const qrLeft = qrLeftSlider ? qrLeftSlider.value + '%' : '50%';
        const qrSize = qrSizeSlider ? parseInt(qrSizeSlider.value) : 75;

        participantsData.forEach((pObj, idx) => {
            const page = document.createElement('div');
            page.className = 'cert-page';

            // Background JPG pemenang (otomatis pakai template khusus gelar ini)
            const certBg = pObj.bg_image || defaultTemplateSrc;
            if (certBg) {
                page.style.backgroundImage = `url('${certBg}')`;
            }

            // Nama Pemenang
            const nameDiv = document.createElement('div');
            nameDiv.className = 'name-text';
            nameDiv.style.top = currentTop;
            nameDiv.style.fontSize = currentSize;
            nameDiv.textContent = pObj.name.trim().toUpperCase();
            page.appendChild(nameDiv);

            // QR Code Keaslian
            if (showQR) {
                const qrBlock = document.createElement('div');
                qrBlock.className = 'qr-block';
                qrBlock.title = 'Klik & tahan (drag) untuk memindahkan QR Code';
                qrBlock.style.top = qrTop;
                qrBlock.style.left = qrLeft;
                qrBlock.style.right = 'auto';
                qrBlock.style.transform = 'translate(-50%, -50%)';

                attachQrDragListeners(qrBlock, page);

                const qrBoxInner = document.createElement('div');
                qrBoxInner.className = 'qr-box-inner';

                try {
                    new QRCode(qrBoxInner, {
                        text: pObj.verify_url || 'https://event.yogyakarawang.com',
                        width: qrSize,
                        height: qrSize,
                        colorDark: "#111827",
                        colorLight: "#ffffff",
                        correctLevel: QRCode.CorrectLevel.M
                    });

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
                        }
                    }, 50);
                } catch (e) {
                    console.error("QR Code failed", e);
                }

                const qrNum = document.createElement('div');
                qrNum.className = 'qr-cert-number';
                qrNum.textContent = 'NO. REG: ' + (pObj.cert_number || '');

                const qrSub = document.createElement('div');
                qrSub.className = 'qr-subtext';
                qrSub.textContent = 'SCAN VERIFIKASI KEASLIAN';

                qrBlock.appendChild(qrBoxInner);
                qrBlock.appendChild(qrNum);
                qrBlock.appendChild(qrSub);
                page.appendChild(qrBlock);
            }

            container.appendChild(page);
        });
    }

    // Upload Single Award JPG
    function uploadSingleAwardJpg(e, awardTitle) {
        e.preventDefault();
        if (!selectedEventId) return;

        const slug = awardTitle.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '');
        const input = document.getElementById(`jpg-input-${slug}`);
        if (!input || !input.files || !input.files[0]) {
            alert('Silakan pilih file gambar JPG desain terlebih dahulu.');
            return;
        }

        const formData = new FormData();
        formData.append('template_image', input.files[0]);
        formData.append('award_title', awardTitle);
        formData.append('_token', csrfToken);

        const btn = document.getElementById(`btn-upload-${slug}`);
        const originalHtml = btn ? btn.innerHTML : '';
        if (btn) {
            btn.innerHTML = '<i class="fa-solid fa-spinner animate-spin"></i> <span>Menyimpan...</span>';
            btn.disabled = true;
        }

        fetch(`{{ url('admin/certificates') }}/${selectedEventId}/winner-template`, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (btn) {
                btn.innerHTML = originalHtml;
                btn.disabled = false;
            }
            if (data.success) {
                // Update in-memory bg_image for this award
                participantsData.forEach(p => {
                    if (p.award_title && p.award_title.toLowerCase() === awardTitle.toLowerCase()) {
                        p.bg_image = data.image_url;
                    }
                });
                generateCertificates();
                showConfirmModal({
                    title: 'Desain JPG Juara Disimpan!',
                    message: data.message,
                    type: 'success',
                    icon: 'fa-solid fa-circle-check',
                    confirmText: 'Selesai',
                    cancelText: 'Tutup'
                });
            } else {
                alert(data.message || 'Gagal mengunggah gambar.');
            }
        })
        .catch(err => {
            if (btn) {
                btn.innerHTML = originalHtml;
                btn.disabled = false;
            }
            console.error(err);
            alert('Terjadi kesalahan saat mengunggah file JPG.');
        });
    }

    // Simpan Pengaturan Posisi Nama & QR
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
        formData.append('show_qr', showQR);
        formData.append('qr_position', qrPosition);
        formData.append('qr_size', qrSize);
        formData.append('qr_top_pos', qrTop);
        formData.append('qr_left_pos', qrLeft);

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
                    message: 'Pengaturan posisi teks nama & QR Code pada sertifikat juara berhasil disimpan.',
                    type: 'success',
                    icon: 'fa-solid fa-circle-check',
                    confirmText: 'Selesai',
                    cancelText: 'OK'
                });
            } else {
                alert(data.message || 'Gagal menyimpan pengaturan.');
            }
        })
        .catch(err => {
            console.error(err);
            alert('Terjadi kesalahan saat menyimpan pengaturan.');
        });
    }

    // Print Trigger
    function triggerPrint() {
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

    document.addEventListener('DOMContentLoaded', function() {
        generateCertificates();
    });
</script>
@endpush
