@extends('layouts.admin')

@section('title', 'Manajemen Event - Admin Yogya Grand Karawang')
@section('page_title', 'Kelola Daftar Event')

@section('content')
<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="bg-white rounded-lg p-5 border border-gray-200 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
        <!-- Status Filter Tabs -->
        <div class="flex items-center gap-2 overflow-x-auto w-full sm:w-auto text-xs font-bold">
            <a href="{{ route('admin.events.index', ['status' => 'ALL']) }}"
               class="px-3.5 py-2 rounded-md transition-colors {{ (!$status || $status === 'ALL') ? 'bg-yogya-red text-white ' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Semua Event
            </a>
            <a href="{{ route('admin.events.index', ['status' => 'UPCOMING']) }}"
               class="px-3.5 py-2 rounded-md transition-colors {{ $status === 'UPCOMING' ? 'bg-yogya-green text-white ' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Akan Datang (Buka)
            </a>
            <a href="{{ route('admin.events.index', ['status' => 'ONGOING']) }}"
               class="px-3.5 py-2 rounded-md transition-colors {{ $status === 'ONGOING' ? 'bg-yogya-yellow text-gray-900' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Sedang Berlangsung
            </a>
            <a href="{{ route('admin.events.index', ['status' => 'COMPLETED']) }}"
               class="px-3.5 py-2 rounded-md transition-colors {{ $status === 'COMPLETED' ? 'bg-gray-800 text-white ' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Telah Selesai
            </a>
        </div>

        <div class="w-full sm:w-auto flex flex-col sm:flex-row gap-2">
            <a href="{{ route('admin.events.archived') }}"
               class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 px-4 py-2.5 rounded-md font-bold text-xs transition-colors">
                <i class="fa-solid fa-box-archive"></i> Arsip Acara ({{ $archivedCount }})
            </a>
            <a href="{{ route('admin.events.create') }}"
               class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-yogya-red hover:bg-yogya-reddark text-white px-4 py-2.5 rounded-md font-bold text-xs transition-colors">
                <i class="fa-solid fa-plus"></i> Tambah Event Baru
            </a>
        </div>
    </div>

    <!-- Events Table -->
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-50 text-gray-600 font-bold text-[10px] border-b border-gray-200">
                    <tr>
                        <th class="p-4">Event & Poster</th>
                        <th class="p-4">Kategori & Jadwal</th>
                        <th class="p-4">Lokasi & Kontak</th>
                        <th class="p-4">Biaya & Kuota</th>
                        <th class="p-4">Status & Sertifikat</th>
                        <th class="p-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($events as $event)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="p-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $event->banner_src }}" alt="{{ $event->title }}" class="w-14 h-12 object-cover rounded-lg border border-gray-200 flex-shrink-0">
                                    <div>
                                        <a href="{{ route('events.show', $event->slug) }}" target="_blank" class="font-bold text-gray-900 text-sm hover:text-yogya-red line-clamp-1">
                                            {{ $event->title }}
                                        </a>
                                        <div class="text-[11px] text-gray-400 font-mono">{{ $event->slug }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="p-4">
                                <span class="bg-gray-100 text-gray-800 font-bold px-2 py-0.5 rounded text-[10px]">
                                    {{ $event->category }}
                                </span>
                                <div class="text-gray-900 font-semibold mt-1">{{ $event->formatted_date }}</div>
                                <div class="text-gray-500 text-[11px]">{{ $event->start_time }} - {{ $event->end_time }}</div>
                            </td>
                            <td class="p-4 max-w-[200px]">
                                <div class="text-gray-900 font-medium line-clamp-1">{{ $event->location }}</div>
                                <div class="text-[11px] text-gray-400 mt-0.5">{{ $event->organizer_contact ?? '-' }}</div>
                            </td>
                            <td class="p-4">
                                <div class="font-bold {{ $event->is_paid ? 'text-gray-900' : 'text-yogya-green' }}">
                                    {{ $event->formatted_price }}
                                </div>
                                <div class="text-[11px] text-gray-500 mt-0.5">
                                    <strong>{{ $event->registered_count }}</strong> / {{ $event->quota }} Kursi
                                </div>
                            </td>
                            <td class="p-4">
                                <div class="flex items-center gap-1.5 flex-wrap mb-1.5">
                                    @if($event->status === 'UPCOMING')
                                        <span class="bg-green-100 text-green-800 px-2 py-0.5 rounded font-bold text-[10px]">UPCOMING</span>
                                    @elseif($event->status === 'ONGOING')
                                        <span class="bg-yellow-100 text-gray-800 px-2 py-0.5 rounded font-bold text-[10px]">ONGOING</span>
                                    @else
                                        <span class="bg-gray-200 text-gray-700 px-2 py-0.5 rounded font-bold text-[10px]">COMPLETED</span>
                                    @endif

                                    @if($event->registration_state === 'UPCOMING_OPEN')
                                        <span class="bg-orange-100 text-orange-800 border border-orange-300 px-2 py-0.5 rounded font-bold text-[10px] flex items-center gap-1">
                                            <i class="fa-solid fa-hourglass-start"></i> Segera Buka
                                        </span>
                                    @elseif($event->registration_state === 'OPEN')
                                        <span class="bg-green-100 text-green-800 border border-green-300 px-2 py-0.5 rounded font-bold text-[10px] flex items-center gap-1">
                                            <i class="fa-solid fa-door-open"></i> Buka
                                        </span>
                                    @elseif($event->registration_state === 'FULL')
                                        <span class="bg-red-100 text-red-700 border border-red-300 px-2 py-0.5 rounded font-bold text-[10px] flex items-center gap-1">
                                            <i class="fa-solid fa-users-slash"></i> Penuh
                                        </span>
                                    @elseif($event->registration_state === 'CLOSED')
                                        <span class="bg-gray-100 text-gray-600 border border-gray-300 px-2 py-0.5 rounded font-bold text-[10px] flex items-center gap-1">
                                            <i class="fa-solid fa-lock"></i> Tutup
                                        </span>
                                    @endif
                                </div>

                                @if($event->countdown_target)
                                    <div class="mb-1.5 inline-flex items-center gap-1 px-2 py-0.5 rounded bg-orange-50 border border-orange-200 text-orange-800 text-[10px] font-mono font-bold"
                                         data-countdown="{{ $event->countdown_target['datetime'] }}"
                                         data-countdown-type="{{ $event->countdown_target['type'] }}"
                                         title="{{ $event->countdown_target['label'] }}: {{ $event->countdown_target['formatted'] }}">
                                        <i class="fa-solid fa-stopwatch"></i>
                                        <span class="countdown-text">{{ $event->countdown_target['type'] === 'opens' ? 'Buka: ' : 'Tutup: ' }}...</span>
                                    </div>
                                @endif

                                <div>
                                    @if($event->certificate_ready)
                                        <span class="text-yogya-green font-semibold text-[10px] flex items-center gap-1">
                                            <i class="fa-solid fa-award"></i> Sertifikat Siap
                                        </span>
                                    @else
                                        <span class="text-gray-400 text-[10px]">Tanpa Sertifikat</span>
                                    @endif
                                </div>
                            </td>
                            <td class="p-4 text-right space-x-1 whitespace-nowrap">
                                <button type="button"
                                        onclick="openShareModal({
                                            id: {{ $event->id }},
                                            title: @js($event->title),
                                            slug: @js($event->slug),
                                            category: @js($event->category),
                                            date: @js($event->formatted_date),
                                            time: @js($event->start_time . ' - ' . $event->end_time . ' WIB'),
                                            location: @js($event->location),
                                            price: @js($event->formatted_price),
                                            url: @js(route('events.show', $event->slug)),
                                            qrUrl: @js(route('admin.events.qr_svg', $event->id))
                                        })"
                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-orange-50 text-yogya-orange hover:bg-yogya-orange hover:text-white transition-colors font-bold text-xs"
                                        title="Bagikan Link & Unduh QR Code Acara">
                                    <i class="fa-solid fa-qrcode"></i>
                                    <span>QR & Link</span>
                                </button>
                                <a href="{{ route('admin.registrations.index', ['event_id' => $event->id]) }}"
                                   class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-red-50 text-yogya-red hover:bg-yogya-red hover:text-white transition-colors font-bold text-xs"
                                   title="Buka Wadah Khusus Peserta {{ $event->title }}">
                                    <i class="fa-solid fa-folder-open"></i>
                                    <span>Wadah ({{ $event->registered_count }})</span>
                                </a>
                                <a href="{{ route('events.show', $event->slug) }}" target="_blank" title="Lihat Tampilan Pengunjung"
                                   class="inline-block p-1.5 rounded-lg bg-gray-100 text-gray-600 hover:bg-gray-200 transition-colors">
                                    <i class="fa-solid fa-eye text-xs"></i>
                                </a>
                                <a href="{{ route('admin.events.edit', $event->id) }}" title="Edit Event"
                                   class="inline-block p-1.5 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200 transition-colors">
                                    <i class="fa-solid fa-pen-to-square text-xs"></i>
                                </a>
                                <form id="archive_event_form_{{ $event->id }}" action="{{ route('admin.events.archive', $event->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="button"
                                            onclick="confirmArchiveEvent('{{ $event->id }}', @js($event->title), {{ (int) $event->certificates_count }})"
                                            title="Arsipkan Acara" class="p-1.5 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200 transition-colors">
                                        <i class="fa-solid fa-box-archive text-xs"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-gray-400">Belum ada data event.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($events->hasPages())
            <div class="p-4 border-t border-gray-100">
                {{ $events->links() }}
            </div>
        @endif
    </div>

</div>

<!-- Modal Bagikan Event & Unduh QR Code Sesuai Tema -->
<div id="share_event_modal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="relative bg-white rounded-xl shadow-2xl max-w-3xl w-full overflow-hidden border border-gray-200 animate-in fade-in zoom-in-95 duration-200 my-8">
        <!-- Modal Header -->
        <div class="bg-yogya-red text-white px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-lg bg-white/20 flex items-center justify-center text-white text-lg">
                    <i class="fa-solid fa-qrcode"></i>
                </div>
                <div>
                    <h3 id="share_modal_title_heading" class="font-bold text-base leading-tight">Bagikan Link & Unduh QR Code Event</h3>
                    <p class="text-xs text-red-100 mt-0.5">Materi promosi resmi siap pakai untuk WhatsApp & Media Sosial</p>
                </div>
            </div>
            <button type="button" onclick="closeShareModal()" class="w-8 h-8 rounded-lg text-white/80 hover:text-white hover:bg-white/20 flex items-center justify-center transition-colors">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <!-- Newly Created Alert Banner (muncul otomatis jika baru selesai buat event) -->
        <div id="share_new_event_banner" class="hidden px-6 pt-5">
            <div class="p-3.5 bg-green-50 border border-green-200 rounded-lg text-green-900 text-xs font-semibold flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <i class="fa-solid fa-circle-check text-yogya-green text-lg shrink-0"></i>
                    <span><strong>Event Baru Berhasil Dibuat!</strong> Link pendaftaran & QR Code promosi telah dibuat otomatis dan siap disebarkan ke pengunjung.</span>
                </div>
                <span class="bg-green-600 text-white text-[10px] uppercase font-bold px-2 py-0.5 rounded shrink-0">Siap Share</span>
            </div>
        </div>

        <!-- Modal Content (Grid: Flyer Preview vs Actions) -->
        <div class="p-6 grid grid-cols-1 md:grid-cols-12 gap-6">
            <!-- Col Kiri: Preview Flyer Promosi Sesuai Tema (md:col-span-5) -->
            <div class="md:col-span-5 flex flex-col items-center">
                <div class="text-xs font-bold text-gray-500 mb-2 flex items-center gap-1.5 self-start">
                    <i class="fa-solid fa-image text-yogya-red"></i>
                    <span>Preview Flyer Promosi (Tema Yogya):</span>
                </div>

                <!-- Flyer Card Container -->
                <div id="share_promo_card" class="w-full bg-white rounded-lg border-2 border-gray-200 shadow-sm overflow-hidden text-center relative">
                    <!-- Strip 4 Warna Yogya -->
                    <div class="flex h-1.5">
                        <span class="flex-1 bg-yogya-red"></span>
                        <span class="flex-1 bg-yogya-green"></span>
                        <span class="flex-1 bg-yogya-yellow"></span>
                        <span class="flex-1 bg-yogya-orange"></span>
                    </div>

                    <!-- Card Header -->
                    <div class="bg-yogya-red text-white py-2.5 px-3 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <img src="{{ asset('logo.png') }}" alt="Yogya" class="h-5 w-auto bg-white p-0.5 rounded">
                            <img src="{{ asset('event-badge.png') }}" alt="Event" class="h-4.5 w-auto">
                        </div>
                        <span class="text-[9px] font-bold tracking-wider text-red-100 uppercase">OFFICIAL EVENT</span>
                    </div>

                    <!-- Card Body -->
                    <div class="p-4 space-y-3">
                        <div>
                            <span id="share_card_category" class="inline-block px-2 py-0.5 bg-red-50 text-yogya-red border border-red-200 rounded text-[10px] font-bold mb-1">
                                Kategori
                            </span>
                            <h4 id="share_card_title" class="font-bold text-gray-900 text-sm leading-snug line-clamp-2">
                                Judul Event
                            </h4>
                        </div>

                        <!-- QR Code Visual -->
                        <div class="bg-gray-50 p-2.5 rounded-lg border border-gray-200 inline-block shadow-inner">
                            <img id="share_card_qr_img" src="" alt="QR Code" class="w-36 h-36 mx-auto object-contain bg-white p-1 rounded">
                            <div class="text-[9px] font-bold text-gray-600 mt-1.5 flex items-center justify-center gap-1">
                                <i class="fa-solid fa-camera text-yogya-red"></i>
                                <span>Scan untuk Daftar E-Tiket</span>
                            </div>
                        </div>

                        <!-- Meta Info -->
                        <div class="text-[11px] text-gray-600 space-y-1 border-t border-gray-100 pt-2 text-left">
                            <div class="flex items-center gap-1.5 truncate">
                                <i class="fa-regular fa-calendar text-yogya-red shrink-0 text-xs"></i>
                                <span id="share_card_date" class="font-semibold truncate">-</span>
                            </div>
                            <div class="flex items-center gap-1.5 truncate">
                                <i class="fa-regular fa-clock text-yogya-green shrink-0 text-xs"></i>
                                <span id="share_card_time" class="truncate">-</span>
                            </div>
                            <div class="flex items-center gap-1.5 truncate">
                                <i class="fa-solid fa-location-dot text-yogya-orange shrink-0 text-xs"></i>
                                <span id="share_card_location" class="truncate">-</span>
                            </div>
                            <div class="flex items-center gap-1.5 truncate">
                                <i class="fa-solid fa-ticket text-gray-500 shrink-0 text-xs"></i>
                                <span id="share_card_price" class="font-bold text-yogya-red truncate">-</span>
                            </div>
                        </div>
                    </div>

                    <!-- Card Footer -->
                    <div class="bg-gray-50 border-t border-gray-200 py-2 px-3 text-[10px] text-gray-500 flex items-center justify-between">
                        <span class="font-semibold text-gray-700">YOGYA Grand Karawang</span>
                        <span class="text-[9px] text-yogya-green font-bold">Terverifikasi</span>
                    </div>
                </div>
            </div>

            <!-- Col Kanan: Action Buttons & Share Controls (md:col-span-7) -->
            <div class="md:col-span-7 flex flex-col justify-between space-y-4">
                <!-- 1. Tautan Langsung -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1.5 flex items-center gap-1.5">
                        <i class="fa-solid fa-link text-yogya-red"></i>
                        <span>Tautan Langsung Pendaftaran Event:</span>
                    </label>
                    <div class="flex items-center gap-2">
                        <input type="text" id="share_link_input" readonly
                               class="flex-1 px-3 py-2 bg-gray-50 border border-gray-300 rounded-md text-xs font-mono text-gray-700 select-all focus:outline-none focus:ring-2 focus:ring-yogya-red">
                        <button type="button" onclick="copyShareLink()" id="share_copy_btn"
                                class="px-3.5 py-2 bg-gray-900 hover:bg-black text-white rounded-md text-xs font-bold transition-all flex items-center gap-1.5 shrink-0">
                            <i class="fa-regular fa-copy"></i>
                            <span id="share_copy_btn_text">Salin</span>
                        </button>
                        <a id="share_open_link_btn" href="#" target="_blank"
                           class="p-2 border border-gray-300 hover:bg-gray-100 text-gray-700 rounded-md text-xs transition-colors shrink-0" title="Buka di tab baru">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        </a>
                    </div>
                    <span id="share_copy_feedback" class="text-[11px] text-yogya-green font-semibold mt-1 hidden block">
                        <i class="fa-solid fa-circle-check"></i> Link pendaftaran berhasil disalin ke clipboard!
                    </span>
                </div>

                <!-- 2. Bagikan Cepat ke WhatsApp -->
                <div class="bg-green-50 border border-green-200 rounded-lg p-3.5">
                    <div class="text-xs font-bold text-green-900 mb-1 flex items-center gap-1.5">
                        <i class="fa-brands fa-whatsapp text-yogya-green text-sm"></i>
                        <span>Sebarkan ke WhatsApp:</span>
                    </div>
                    <p class="text-[11px] text-gray-600 mb-2.5 leading-relaxed">
                        Kirim teks pengumuman resmi dan tautan pendaftaran langsung ke chat pelanggan, grup komunitas, atau broadcast status.
                    </p>
                    <a id="share_whatsapp_btn" href="#" target="_blank"
                       class="inline-flex items-center justify-center gap-2 w-full bg-yogya-green hover:bg-yogya-greendark text-white py-2 px-3 rounded-md font-bold text-xs transition-colors shadow-sm">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                        <span>Bagikan ke WhatsApp Sekarang</span>
                    </a>
                </div>

                <!-- 3. Download Options -->
                <div>
                    <div class="text-xs font-bold text-gray-700 mb-2 flex items-center gap-1.5">
                        <i class="fa-solid fa-download text-yogya-red"></i>
                        <span>Unduh Materi Promosi:</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                        <!-- Unduh Flyer Lengkap (PNG) -->
                        <button type="button" onclick="downloadPromoFlyerPng()" id="download_flyer_btn"
                                class="flex items-center justify-center gap-2 bg-yogya-red hover:bg-yogya-reddark text-white p-2.5 rounded-md text-xs font-bold transition-colors shadow-sm">
                            <i class="fa-solid fa-file-image"></i>
                            <span>Unduh Flyer Promosi (PNG)</span>
                        </button>

                        <!-- Unduh QR Saja (PNG) -->
                        <button type="button" onclick="downloadQrCodeOnlyPng()"
                                class="flex items-center justify-center gap-2 bg-white hover:bg-gray-50 text-gray-800 border border-gray-300 p-2.5 rounded-md text-xs font-bold transition-colors shadow-sm">
                            <i class="fa-solid fa-qrcode text-yogya-red"></i>
                            <span>Unduh QR Code (PNG)</span>
                        </button>

                        <!-- Unduh QR Vektor (SVG) -->
                        <a id="share_download_svg_btn" href="#" download
                           class="flex items-center justify-center gap-2 bg-white hover:bg-gray-50 text-gray-800 border border-gray-300 p-2.5 rounded-md text-xs font-bold transition-colors shadow-sm">
                            <i class="fa-solid fa-bezier-curve text-yogya-green"></i>
                            <span>Unduh QR Vektor (SVG)</span>
                        </a>

                        <!-- Print Flyer Langsung -->
                        <button type="button" onclick="printPromoCard()"
                                class="flex items-center justify-center gap-2 bg-white hover:bg-gray-50 text-gray-800 border border-gray-300 p-2.5 rounded-md text-xs font-bold transition-colors shadow-sm">
                            <i class="fa-solid fa-print text-gray-600"></i>
                            <span>Cetak Standee / Flyer</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="bg-gray-50 border-t border-gray-200 px-6 py-3 flex items-center justify-between">
            <span class="text-xs text-gray-500 flex items-center gap-1.5">
                <i class="fa-solid fa-shield-halved text-yogya-green"></i>
                <span>QR Code resmi Yogya Grand Karawang</span>
            </span>
            <button type="button" onclick="closeShareModal()" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-md text-xs font-bold transition-colors">
                Tutup
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let activeShareEventData = null;

    function escapeHtmlText(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function openShareModal(data, isNewlyCreated = false) {
        activeShareEventData = data;

        // Populate Flyer Card
        document.getElementById('share_card_title').textContent = data.title;
        document.getElementById('share_card_category').textContent = data.category;
        document.getElementById('share_card_date').textContent = data.date;
        document.getElementById('share_card_time').textContent = data.time;
        document.getElementById('share_card_location').textContent = data.location;
        document.getElementById('share_card_price').textContent = data.price;
        document.getElementById('share_card_qr_img').src = data.qrUrl + '?size=320';

        // Populate Links & Actions
        document.getElementById('share_link_input').value = data.url;
        document.getElementById('share_open_link_btn').href = data.url;
        document.getElementById('share_download_svg_btn').href = data.qrUrl + '?download=1';

        // Format WhatsApp Message
        const waText = `*Pendaftaran Event Resmi Yogya Grand Karawang* 📢\n\n` +
            `*${data.title}*\n` +
            `🏷️ Kategori: ${data.category}\n` +
            `📅 Tanggal: ${data.date}\n` +
            `⏰ Jam: ${data.time}\n` +
            `📍 Lokasi: ${data.location}\n` +
            `💰 Biaya: ${data.price}\n\n` +
            `Yuk daftar sekarang dan amankan E-Tiket digitalmu melalui tautan resmi berikut:\n` +
            `${data.url}\n\n` +
            `_YOGYA Grand Karawang • Sahabat Keluarga Anda_`;

        document.getElementById('share_whatsapp_btn').href = 'https://api.whatsapp.com/send?text=' + encodeURIComponent(waText);

        // Header and Banner
        const banner = document.getElementById('share_new_event_banner');
        const heading = document.getElementById('share_modal_title_heading');
        if (isNewlyCreated) {
            banner.classList.remove('hidden');
            heading.textContent = '🎉 Event Baru Berhasil Dibuat!';
        } else {
            banner.classList.add('hidden');
            heading.textContent = 'Bagikan Link & Unduh QR Code Event';
        }

        // Reset copy feedback
        document.getElementById('share_copy_feedback').classList.add('hidden');
        document.getElementById('share_copy_btn_text').textContent = 'Salin';

        // Show Modal
        document.getElementById('share_event_modal').classList.remove('hidden');
    }

    function closeShareModal() {
        document.getElementById('share_event_modal').classList.add('hidden');
    }

    function copyShareLink() {
        const input = document.getElementById('share_link_input');
        input.select();
        input.setSelectionRange(0, 99999);

        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(input.value).then(() => {
                showCopySuccess();
            }).catch(() => {
                document.execCommand('copy');
                showCopySuccess();
            });
        } else {
            document.execCommand('copy');
            showCopySuccess();
        }
    }

    function showCopySuccess() {
        const feedback = document.getElementById('share_copy_feedback');
        const btnText = document.getElementById('share_copy_btn_text');
        feedback.classList.remove('hidden');
        btnText.textContent = 'Tersalin!';
        setTimeout(() => {
            btnText.textContent = 'Salin';
            feedback.classList.add('hidden');
        }, 3000);
    }

    function downloadQrCodeOnlyPng() {
        if (!activeShareEventData) return;
        const img = new Image();
        img.crossOrigin = 'anonymous';
        img.onload = function() {
            const canvas = document.createElement('canvas');
            canvas.width = 800;
            canvas.height = 800;
            const ctx = canvas.getContext('2d');

            // White background
            ctx.fillStyle = '#FFFFFF';
            ctx.fillRect(0, 0, 800, 800);

            // Draw QR code with 40px margin
            ctx.drawImage(img, 40, 40, 720, 720);

            const a = document.createElement('a');
            a.download = 'QR-' + activeShareEventData.slug + '.png';
            a.href = canvas.toDataURL('image/png');
            a.click();
        };
        img.src = activeShareEventData.qrUrl + '?size=720';
    }

    function downloadPromoFlyerPng() {
        if (!activeShareEventData) return;
        const img = new Image();
        img.crossOrigin = 'anonymous';
        img.onload = function() {
            const canvas = document.createElement('canvas');
            canvas.width = 800;
            canvas.height = 1150;
            const ctx = canvas.getContext('2d');

            // Background
            ctx.fillStyle = '#FFFFFF';
            ctx.fillRect(0, 0, 800, 1150);

            // Strip 4 warna Yogya (height 12px)
            ctx.fillStyle = '#D81A22'; ctx.fillRect(0, 0, 200, 12);
            ctx.fillStyle = '#009640'; ctx.fillRect(200, 0, 200, 12);
            ctx.fillStyle = '#FFDE00'; ctx.fillRect(400, 0, 200, 12);
            ctx.fillStyle = '#F7941D'; ctx.fillRect(600, 0, 200, 12);

            // Red Header Banner
            ctx.fillStyle = '#D81A22';
            ctx.fillRect(0, 12, 800, 130);

            // Header Text
            ctx.fillStyle = '#FFFFFF';
            ctx.font = 'bold 30px system-ui, sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText('YOGYA GRAND KARAWANG', 400, 68);

            ctx.fillStyle = '#FFDE00';
            ctx.font = 'bold 15px system-ui, sans-serif';
            ctx.letterSpacing = '2px';
            ctx.fillText('PORTAL PENDAFTARAN EVENT RESMI', 400, 105);

            // Category Pill
            ctx.fillStyle = '#FEE2E2';
            const catText = activeShareEventData.category.toUpperCase();
            ctx.font = 'bold 14px system-ui, sans-serif';
            const catMetrics = ctx.measureText(catText);
            const pillW = catMetrics.width + 30;
            ctx.beginPath();
            ctx.roundRect(400 - pillW / 2, 170, pillW, 32, 16);
            ctx.fill();

            ctx.fillStyle = '#D81A22';
            ctx.fillText(catText, 400, 191);

            // Event Title
            ctx.fillStyle = '#111827';
            ctx.font = 'bold 26px system-ui, sans-serif';
            const maxTitleW = 700;
            const words = activeShareEventData.title.split(' ');
            let line = '';
            let titleY = 240;
            for (let n = 0; n < words.length; n++) {
                const testLine = line + words[n] + ' ';
                const testWidth = ctx.measureText(testLine).width;
                if (testWidth > maxTitleW && n > 0) {
                    ctx.fillText(line, 400, titleY);
                    line = words[n] + ' ';
                    titleY += 34;
                } else {
                    line = testLine;
                }
            }
            ctx.fillText(line, 400, titleY);

            // QR Box Background
            const qrBoxY = titleY + 30;
            ctx.fillStyle = '#F9FAFB';
            ctx.strokeStyle = '#E5E7EB';
            ctx.lineWidth = 2;
            ctx.beginPath();
            ctx.roundRect(225, qrBoxY, 350, 420, 16);
            ctx.fill();
            ctx.stroke();

            // Draw QR Code
            ctx.drawImage(img, 255, qrBoxY + 30, 290, 290);

            // Scan Text below QR
            ctx.fillStyle = '#D81A22';
            ctx.font = 'bold 17px system-ui, sans-serif';
            ctx.fillText('SCAN UNTUK DAFTAR E-TIKET', 400, qrBoxY + 355);

            ctx.fillStyle = '#6B7280';
            ctx.font = '13px system-ui, sans-serif';
            ctx.fillText('Arahkan kamera HP ke kode QR di atas', 400, qrBoxY + 382);

            // Meta Info Container
            const metaY = qrBoxY + 450;
            ctx.fillStyle = '#FFFFFF';
            ctx.strokeStyle = '#E5E7EB';
            ctx.lineWidth = 1.5;
            ctx.beginPath();
            ctx.roundRect(50, metaY, 700, 120, 12);
            ctx.fill();
            ctx.stroke();

            ctx.textAlign = 'left';
            ctx.fillStyle = '#1F2937';
            ctx.font = 'bold 15px system-ui, sans-serif';
            ctx.fillText('📅 ' + activeShareEventData.date + ' (' + activeShareEventData.time + ')', 80, metaY + 40);
            ctx.fillText('📍 ' + activeShareEventData.location, 80, metaY + 72);
            ctx.fillText('🎟️ ' + activeShareEventData.price, 80, metaY + 102);

            // Footer
            ctx.fillStyle = '#F3F4F6';
            ctx.fillRect(0, 1070, 800, 80);

            ctx.textAlign = 'center';
            ctx.fillStyle = '#4B5563';
            ctx.font = 'bold 14px system-ui, sans-serif';
            ctx.fillText('Yogya Grand Karawang • Jl. Kertabumi No. 43 Karawang Kulon', 400, 1105);

            ctx.fillStyle = '#9CA3AF';
            ctx.font = '12px system-ui, sans-serif';
            ctx.fillText('Customer Care WhatsApp: 0812-9876-5432 • Sistem E-Tiket Resmi', 400, 1130);

            // Trigger Download
            const a = document.createElement('a');
            a.download = 'Flyer-Promosi-' + activeShareEventData.slug + '.png';
            a.href = canvas.toDataURL('image/png');
            a.click();
        };
        img.src = activeShareEventData.qrUrl + '?size=700';
    }

    function printPromoCard() {
        if (!activeShareEventData) return;
        const printWindow = window.open('', '_blank');
        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Cetak Flyer: ${escapeHtmlText(activeShareEventData.title)}</title>
                <style>
                    @page { size: A4 portrait; margin: 15mm; }
                    body { font-family: system-ui, sans-serif; text-align: center; color: #111; margin: 0; padding: 0; }
                    .flyer-box { border: 3px solid #D81A22; border-radius: 16px; padding: 30px; max-width: 600px; margin: 0 auto; }
                    .header-strip { display: flex; height: 6px; margin-bottom: 20px; }
                    .s1 { flex: 1; background: #D81A22; }
                    .s2 { flex: 1; background: #009640; }
                    .s3 { flex: 1; background: #FFDE00; }
                    .s4 { flex: 1; background: #F7941D; }
                    h1 { color: #D81A22; margin: 0 0 5px; font-size: 24px; }
                    h2 { font-size: 20px; margin: 10px 0 15px; }
                    .cat { display: inline-block; background: #fee2e2; color: #D81A22; font-weight: bold; font-size: 12px; padding: 4px 12px; border-radius: 20px; }
                    .qr-wrap { background: #f9fafb; border: 2px dashed #D81A22; display: inline-block; padding: 20px; border-radius: 16px; margin: 20px 0; }
                    .qr-wrap img { width: 240px; height: 240px; display: block; }
                    .meta { background: #f3f4f6; border-radius: 10px; padding: 15px; font-size: 14px; line-height: 1.6; text-align: left; }
                    .footer { font-size: 12px; color: #666; margin-top: 20px; }
                </style>
            </head>
            <body>
                <div class="flyer-box">
                    <div class="header-strip"><div class="s1"></div><div class="s2"></div><div class="s3"></div><div class="s4"></div></div>
                    <h1>YOGYA GRAND KARAWANG</h1>
                    <div class="cat">${escapeHtmlText(activeShareEventData.category)}</div>
                    <h2>${escapeHtmlText(activeShareEventData.title)}</h2>
                    <div class="qr-wrap">
                        <img src="${activeShareEventData.qrUrl}?size=350" alt="QR Code">
                        <p style="margin: 10px 0 0; font-weight: bold; color: #D81A22; font-size: 13px;">SCAN UNTUK MENDAFTAR E-TIKET</p>
                    </div>
                    <div class="meta">
                        <div>📅 <strong>Jadwal:</strong> ${escapeHtmlText(activeShareEventData.date)} (${escapeHtmlText(activeShareEventData.time)})</div>
                        <div>📍 <strong>Lokasi:</strong> ${escapeHtmlText(activeShareEventData.location)}</div>
                        <div>🎟️ <strong>Biaya:</strong> ${escapeHtmlText(activeShareEventData.price)}</div>
                    </div>
                    <div class="footer">
                        Yogya Grand Karawang • Jl. Kertabumi No. 43 Karawang Kulon<br>
                        Link: ${escapeHtmlText(activeShareEventData.url)}
                    </div>
                </div>
                <script>
                    window.onload = function() { window.print(); }
                <\/script>
            </body>
            </html>
        `);
        printWindow.document.close();
    }
</script>

@if(session('newly_created_event_id'))
    @php
        $newlyCreatedEvent = \App\Models\Event::find(session('newly_created_event_id'));
    @endphp
    @if($newlyCreatedEvent)
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                openShareModal({
                    id: {{ $newlyCreatedEvent->id }},
                    title: @js($newlyCreatedEvent->title),
                    slug: @js($newlyCreatedEvent->slug),
                    category: @js($newlyCreatedEvent->category),
                    date: @js($newlyCreatedEvent->formatted_date),
                    time: @js($newlyCreatedEvent->start_time . ' - ' . $newlyCreatedEvent->end_time . ' WIB'),
                    location: @js($newlyCreatedEvent->location),
                    price: @js($newlyCreatedEvent->formatted_price),
                    url: @js(route('events.show', $newlyCreatedEvent->slug)),
                    qrUrl: @js(route('admin.events.qr_svg', $newlyCreatedEvent->id))
                }, true);
            });
        </script>
    @endif
@endif

<script>
    function confirmArchiveEvent(id, title, certCount) {
        const certInfo = certCount > 0 ? ` dan <strong>${certCount} sertifikat tetap berlaku</strong>` : '';
        showConfirmModal({
            title: 'Arsipkan acara ini?',
            message: `Acara <strong>"${escapeHtmlText(title)}"</strong> akan disembunyikan dari web pengunjung dan daftar event.<br><span class="text-gray-600 text-[11px] mt-1 block">Data peserta tetap tersimpan${certInfo}. Bisa dipulihkan kapan saja dari menu Arsip Acara.</span>`,
            type: 'warning',
            icon: 'fa-solid fa-box-archive',
            confirmText: 'Ya, Arsipkan',
            cancelText: 'Batal',
            onConfirm: () => {
                document.getElementById('archive_event_form_' + id).submit();
            }
        });
    }
</script>
@endpush
@endsection

