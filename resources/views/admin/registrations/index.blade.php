@extends('layouts.admin')

@section('title', ($selectedEvent ? 'Wadah: ' . $selectedEvent->title : 'Wadah Peserta Event') . ' - Admin Yogya Grand Karawang')
@section('page_title', $selectedEvent ? 'Wadah Peserta: ' . $selectedEvent->title : 'Wadah Peserta & Monitoring Presensi')

@section('content')
<div class="space-y-6">

    <!-- Section 1: Pilihan Wadah Event -->
    <div>
        <div class="flex items-center justify-between mb-3">
            <div>
                <h2 class="text-sm font-semibold text-gray-900 flex items-center gap-2">
                    <i class="fa-solid fa-boxes-stacked text-yogya-red"></i>
                    <span>Pilih Wadah Kegiatan / Event</span>
                </h2>
                <p class="text-xs text-gray-500">Pilih salah satu wadah untuk melihat daftar peserta event tersebut.</p>
            </div>
            @if($selectedEvent)
                <a href="{{ route('admin.registrations.index') }}" class="text-xs font-semibold text-gray-700 hover:text-yogya-red bg-white border border-gray-300 hover:bg-gray-50 px-3 py-1.5 rounded-md flex items-center gap-1.5 transition-colors">
                    <i class="fa-solid fa-layer-group"></i> Tampilkan Semua Wadah
                </a>
            @endif
        </div>

        <!-- Wadah Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <!-- Card: Semua Event -->
            <a href="{{ route('admin.registrations.index') }}"
               class="p-3.5 rounded-lg border transition-colors flex flex-col justify-between {{ !$selectedEvent ? 'bg-red-50 border-yogya-red' : 'bg-white border-gray-200 hover:bg-gray-50' }}">
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="w-7 h-7 rounded-md {{ !$selectedEvent ? 'bg-yogya-red text-white' : 'bg-gray-100 text-gray-600' }} flex items-center justify-center text-xs">
                            <i class="fa-solid fa-layer-group"></i>
                        </span>
                        @if(!$selectedEvent)
                            <span class="text-[10px] bg-yogya-red text-white px-1.5 py-0.5 rounded-md font-semibold">Aktif</span>
                        @endif
                    </div>
                    <div class="font-semibold text-xs text-gray-900 leading-tight">Semua Kegiatan</div>
                    <div class="text-[11px] text-gray-500 mt-0.5">Gabungan semua peserta</div>
                </div>
                <div class="mt-3 pt-2 border-t border-gray-200 flex items-center justify-between text-[11px]">
                    <span class="text-gray-500 font-medium">Total:</span>
                    <span class="font-bold text-gray-900">{{ $totalAllRegistrations }} Peserta</span>
                </div>
            </a>

            <!-- Cards: Each Event Wadah -->
            @foreach($events as $evt)
                @php
                    $isSelected = ($selectedEvent && $selectedEvent->id === $evt->id);
                    $iconClass = 'fa-calendar-days';
                    if (str_contains(strtolower($evt->title), 'mewarnai') || str_contains(strtolower($evt->title), 'gambar')) {
                        $iconClass = 'fa-palette';
                    } elseif (str_contains(strtolower($evt->title), 'zumba') || str_contains(strtolower($evt->title), 'walk') || str_contains(strtolower($evt->title), 'run')) {
                        $iconClass = 'fa-person-running';
                    } elseif (str_contains(strtolower($evt->title), 'cook') || str_contains(strtolower($evt->title), 'masak')) {
                        $iconClass = 'fa-utensils';
                    } elseif (str_contains(strtolower($evt->title), 'dance') || str_contains(strtolower($evt->title), 'k-pop')) {
                        $iconClass = 'fa-music';
                    }
                @endphp
                <a href="{{ route('admin.registrations.index', ['event_id' => $evt->id]) }}"
                   class="p-3.5 rounded-lg border transition-colors flex flex-col justify-between {{ $isSelected ? 'bg-red-50 border-yogya-red' : 'bg-white border-gray-200 hover:bg-gray-50' }}">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="w-7 h-7 rounded-md {{ $isSelected ? 'bg-yogya-red text-white' : 'bg-gray-100 text-gray-600' }} flex items-center justify-center text-xs">
                                <i class="fa-solid {{ $iconClass }}"></i>
                            </span>
                            @if($isSelected)
                                <span class="text-[10px] bg-yogya-red text-white px-1.5 py-0.5 rounded-md font-semibold">Wadah Dibuka</span>
                            @else
                                <span class="text-[10px] bg-gray-100 text-gray-600 px-1.5 py-0.5 rounded-md font-medium">{{ $evt->category }}</span>
                            @endif
                        </div>
                        <div class="font-semibold text-xs text-gray-900 leading-tight line-clamp-2" title="{{ $evt->title }}">
                            {{ $evt->title }}
                        </div>
                        <div class="text-[11px] text-gray-500 mt-1">
                            <i class="fa-regular fa-calendar"></i> {{ $evt->formatted_date }}
                        </div>

                        @if($evt->countdown_target)
                            <div class="mt-1.5 inline-flex items-center gap-1 px-1.5 py-0.5 rounded-md bg-orange-50 border border-orange-200 text-orange-800 text-[10px] font-mono font-bold"
                                 data-countdown="{{ $evt->countdown_target['datetime'] }}"
                                 data-countdown-type="{{ $evt->countdown_target['type'] }}"
                                 title="{{ $evt->countdown_target['label'] }}: {{ $evt->countdown_target['formatted'] }}">
                                <i class="fa-solid fa-stopwatch text-orange-600"></i>
                                <span class="countdown-text">{{ $evt->countdown_target['type'] === 'opens' ? 'Buka: ' : 'Tutup: ' }}...</span>
                            </div>
                        @endif
                    </div>
                    <div class="mt-3 pt-2 border-t border-gray-200 flex items-center justify-between text-[11px]">
                        <span class="text-gray-500 font-medium">Peserta:</span>
                        <span class="font-bold text-gray-900">
                            {{ $evt->total_registered }} <span class="text-[10px] text-gray-400 font-normal">/ {{ $evt->quota }}</span>
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>

    <!-- Section 2: Detail Wadah Event (jika event dipilih) -->
    @if($selectedEvent)
        <div class="bg-white rounded-lg border border-gray-200 p-5">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="space-y-1">
                    <div class="inline-flex items-center gap-1.5 bg-red-50 text-yogya-red border border-red-200 text-[11px] font-semibold px-2 py-0.5 rounded-md">
                        <i class="fa-solid fa-folder-open"></i> Wadah Khusus Event Terbuka
                    </div>
                    @if($selectedEvent->archived_at)
                        <a href="{{ route('admin.events.archived') }}" class="inline-flex items-center gap-1.5 bg-gray-100 text-gray-700 border border-gray-300 text-[11px] font-semibold px-2 py-0.5 rounded-md hover:bg-gray-200 transition-colors">
                            <i class="fa-solid fa-box-archive"></i> Acara diarsipkan
                        </a>
                    @endif
                    <h1 class="text-lg md:text-xl font-bold text-gray-900 leading-tight">
                        {{ $selectedEvent->title }}
                    </h1>
                    <div class="flex flex-wrap items-center gap-3 text-xs text-gray-500 pt-1">
                        <span><i class="fa-solid fa-calendar-day mr-1"></i> {{ $selectedEvent->formatted_date }} ({{ $selectedEvent->start_time }} - {{ $selectedEvent->end_time }})</span>
                        <span>•</span>
                        <span><i class="fa-solid fa-location-dot mr-1"></i> {{ $selectedEvent->location }}</span>
                        <span>•</span>
                        <span><i class="fa-solid fa-ticket mr-1"></i> Kuota: <strong class="text-gray-900">{{ $selectedEvent->total_registered }}</strong> / {{ $selectedEvent->quota }} Kursi</span>
                    </div>
                </div>

                <!-- Wadah Action Buttons -->
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('admin.certificates.print_hub', ['event_id' => $selectedEvent->id]) }}"
                       class="inline-flex items-center gap-1.5 bg-yogya-red hover:bg-yogya-reddark text-white px-3 py-2 rounded-md text-xs font-semibold transition-colors"
                       title="Cetak Sertifikat Masal untuk {{ $selectedEvent->title }}">
                        <i class="fa-solid fa-award"></i> Cetak Sertifikat
                    </a>
                    <a href="{{ route('admin.registrations.export', ['event_id' => $selectedEvent->id]) }}"
                       class="inline-flex items-center gap-1.5 bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 px-3 py-2 rounded-md text-xs font-semibold transition-colors">
                        <i class="fa-solid fa-file-excel text-yogya-green"></i> Export Excel (.xlsx)
                    </a>
                    <a href="{{ route('admin.reports.attendance', ['event_id' => $selectedEvent->id]) }}"
                       class="inline-flex items-center gap-1.5 bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 px-3 py-2 rounded-md text-xs font-semibold transition-colors">
                        <i class="fa-solid fa-print"></i> Cetak Berita Acara
                    </a>
                </div>
            </div>

            <!-- Statistik Wadah -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-5 pt-5 border-t border-gray-200 text-xs">
                <div class="bg-gray-50 border border-gray-200 rounded-md p-3">
                    <div class="text-[11px] text-gray-500 font-medium">Total Terdaftar</div>
                    <div class="text-base font-bold text-gray-900">{{ $selectedEvent->total_registered }} <span class="text-xs font-normal text-gray-500">Orang</span></div>
                </div>
                <div class="bg-gray-50 border border-gray-200 rounded-md p-3">
                    <div class="text-[11px] text-gray-500 font-medium">Sudah Hadir</div>
                    <div class="text-base font-bold text-yogya-green">{{ $selectedEvent->checked_in_count }} <span class="text-xs font-normal text-gray-500">Orang</span></div>
                </div>
                <div class="bg-gray-50 border border-gray-200 rounded-md p-3">
                    <div class="text-[11px] text-gray-500 font-medium">Belum Hadir</div>
                    <div class="text-base font-bold text-gray-900">{{ max(0, $selectedEvent->total_registered - $selectedEvent->checked_in_count) }} <span class="text-xs font-normal text-gray-500">Orang</span></div>
                </div>
                <div class="bg-orange-50 border border-orange-200 rounded-md p-3">
                    <div class="text-[11px] text-orange-800 font-medium">Perlu Verifikasi Bayar</div>
                    <div class="text-base font-bold text-orange-800">{{ $selectedEvent->pending_count }} <span class="text-xs font-normal">Peserta</span></div>
                </div>
            </div>

            <!-- Timer & Jadwal Pendaftaran -->
            @php
                $hasSchedule = !empty($selectedEvent->registration_opens_at) || !empty($selectedEvent->registration_closes_at);
            @endphp
            <div class="mt-5 pt-5 border-t border-gray-200">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                    <!-- Kiri: Info & Status Countdown -->
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-md bg-gray-100 text-gray-600 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-stopwatch"></i>
                        </div>
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="text-sm font-semibold text-gray-900">Timer & Jadwal Otomatis</span>

                                @if($hasSchedule)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-semibold bg-green-100 text-green-800">
                                        <i class="fa-solid fa-circle-check text-[9px]"></i> Timer Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[11px] font-semibold bg-gray-100 text-gray-600">
                                        <i class="fa-solid fa-circle-pause text-[9px]"></i> Timer Nonaktif
                                    </span>
                                @endif

                                @if($selectedEvent->registration_state === 'UPCOMING_OPEN')
                                    <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-yogya-yellow text-gray-900">
                                        <i class="fa-solid fa-hourglass-start"></i> Segera Buka
                                    </span>
                                @elseif($selectedEvent->registration_state === 'OPEN')
                                    <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-green-100 text-green-800">
                                        <i class="fa-solid fa-door-open"></i> Pendaftaran Buka
                                    </span>
                                @elseif($selectedEvent->registration_state === 'CLOSED')
                                    <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-gray-200 text-gray-800">
                                        <i class="fa-solid fa-lock"></i> Pendaftaran Ditutup
                                    </span>
                                @endif
                            </div>

                            <!-- Countdown Ticker Text -->
                            @if($selectedEvent->countdown_target)
                                <div class="text-xs text-gray-600 mt-1.5 flex items-center gap-2 flex-wrap"
                                     data-countdown="{{ $selectedEvent->countdown_target['datetime'] }}"
                                     data-countdown-type="{{ $selectedEvent->countdown_target['type'] }}"
                                     title="{{ $selectedEvent->countdown_target['label'] }}: {{ $selectedEvent->countdown_target['formatted'] }}">
                                    <span class="font-semibold text-gray-800 flex items-center gap-1">
                                        <i class="fa-regular fa-clock text-gray-500"></i>
                                        {{ $selectedEvent->countdown_target['label'] }}:
                                    </span>
                                    <span class="countdown-text font-mono font-bold text-gray-900 bg-gray-100 px-2 py-0.5 rounded-md">Menghitung...</span>
                                    <span class="text-[11px] text-gray-500">({{ $selectedEvent->countdown_target['formatted'] }})</span>
                                </div>
                            @else
                                <div class="text-xs text-gray-500 mt-1">
                                    Pendaftaran dibuka bebas tanpa batas waktu. Aktifkan toggle untuk menjadwalkan buka & tutup otomatis.
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Kanan: Toggle & Tombol Atur Jam -->
                    <div class="flex items-center gap-2.5 self-start lg:self-center flex-wrap">
                        <!-- Toggle Timer Otomatis -->
                        <div class="inline-flex items-center gap-2.5 bg-gray-50 border border-gray-300 px-3 py-1.5 rounded-md select-none">
                            <span class="text-xs font-semibold text-gray-700">Timer:</span>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" id="wadah_timer_toggle" class="sr-only peer"
                                       {{ $hasSchedule ? 'checked' : '' }}
                                       onchange="handleWadahTimerToggle(this)">
                                <div class="w-11 h-6 bg-gray-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-yogya-green"></div>
                            </label>
                            <span id="wadah_timer_toggle_label" class="text-xs font-bold {{ $hasSchedule ? 'text-yogya-green' : 'text-gray-500' }}">
                                {{ $hasSchedule ? 'AKTIF' : 'OFF' }}
                            </span>
                        </div>

                        <!-- Tombol Buka Form Jam -->
                        <button type="button" onclick="toggleWadahTimerPanel()"
                                id="btn_toggle_wadah_panel"
                                class="inline-flex items-center gap-1.5 bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 font-semibold text-xs px-3 py-2 rounded-md transition-colors">
                            <i class="fa-solid fa-clock-rotate-left text-xs"></i>
                            <span>Set Jam Timer</span>
                            <i id="wadah_panel_chevron" class="fa-solid fa-chevron-down text-[10px] transition-transform {{ $hasSchedule ? 'rotate-180' : '' }}"></i>
                        </button>
                    </div>
                </div>

                <!-- Hidden Toggle Form for instant deactivation -->
                <form id="wadah_toggle_off_form" action="{{ route('admin.events.quick_schedule', $selectedEvent->id) }}" method="POST" class="hidden">
                    @csrf
                    <input type="hidden" name="action" value="toggle">
                    <input type="hidden" name="timer_enabled" value="0">
                </form>

                <!-- Form Jadwal Buka & Tutup (bisa dibuka/tutup) -->
                <div id="wadah_timer_panel" class="{{ $hasSchedule ? '' : 'hidden' }} mt-4 pt-4 border-t border-gray-200">
                    <form id="wadah_save_timer_form" action="{{ route('admin.events.quick_schedule', $selectedEvent->id) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                        @csrf
                        <input type="hidden" name="action" value="save_dates">

                        <!-- Jam Buka Otomatis -->
                        <div class="sm:col-span-4">
                            <label class="block text-xs font-medium text-gray-700 mb-1 flex items-center gap-1.5">
                                <i class="fa-regular fa-clock text-yogya-green"></i> Jam Buka Otomatis (WIB)
                            </label>
                            <input type="datetime-local" id="input_reg_opens_at" name="registration_opens_at"
                                   value="{{ optional($selectedEvent->registration_opens_at)->format('Y-m-d\\TH:i') }}"
                                   class="w-full px-3 py-2 bg-white text-gray-900 border border-gray-300 rounded-md text-xs focus:outline-none focus:border-yogya-red">
                            <span class="text-[11px] text-gray-500 block mt-1">Kosongkan jika ingin langsung dibuka sejak awal.</span>
                        </div>

                        <!-- Jam Tutup Otomatis -->
                        <div class="sm:col-span-4">
                            <label class="block text-xs font-medium text-gray-700 mb-1 flex items-center gap-1.5">
                                <i class="fa-solid fa-lock text-yogya-red"></i> Jam Tutup Otomatis (WIB)
                            </label>
                            <input type="datetime-local" id="input_reg_closes_at" name="registration_closes_at"
                                   value="{{ optional($selectedEvent->registration_closes_at)->format('Y-m-d\\TH:i') }}"
                                   class="w-full px-3 py-2 bg-white text-gray-900 border border-gray-300 rounded-md text-xs focus:outline-none focus:border-yogya-red">
                            <span class="text-[11px] text-gray-500 block mt-1">Formulir terkunci otomatis saat jam ini tercapai.</span>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="sm:col-span-4 flex items-center gap-2">
                            <button type="submit" class="flex-1 bg-yogya-green hover:bg-yogya-greendark text-white font-semibold text-xs py-2.5 px-3 rounded-md transition-colors flex items-center justify-center gap-1.5">
                                <i class="fa-solid fa-floppy-disk text-sm"></i>
                                <span>Simpan Pengaturan Timer</span>
                            </button>

                            @if($hasSchedule)
                                <button type="button" onclick="confirmResetWadahTimer()"
                                        class="bg-white hover:bg-red-50 text-yogya-red border border-gray-300 font-semibold text-xs py-2.5 px-3 rounded-md transition-colors flex items-center gap-1"
                                        title="Hapus / Reset Timer Otomatis">
                                    <i class="fa-solid fa-power-off"></i>
                                    <span class="hidden xl:inline">Reset</span>
                                </button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- Section 3: Filter & Pencarian -->
    <div class="bg-white rounded-lg p-4 border border-gray-200">
        <form action="{{ route('admin.registrations.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            @if($selectedEvent)
                <input type="hidden" name="event_id" value="{{ $selectedEvent->id }}">
            @else
                <!-- Dropdown Event jika Semua Wadah dipilih -->
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Pilih Wadah Event</label>
                    <select name="event_id" onchange="this.form.submit()" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-xs font-medium focus:outline-none focus:border-yogya-red">
                        <option value="ALL">Semua Wadah (Gabungan)</option>
                        @foreach($events as $evt)
                            <option value="{{ $evt->id }}" {{ $eventId == $evt->id ? 'selected' : '' }}>
                                {{ $evt->title }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            <!-- Filter Status Kehadiran -->
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Status Kehadiran</label>
                <select name="status" onchange="this.form.submit()" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-xs font-medium focus:outline-none focus:border-yogya-red">
                    <option value="ALL" {{ (!$status || $status === 'ALL') ? 'selected' : '' }}>Semua Presensi</option>
                    <option value="CHECKED_IN" {{ $status === 'CHECKED_IN' ? 'selected' : '' }}>Sudah Hadir (Checked-in)</option>
                    <option value="REGISTERED" {{ $status === 'REGISTERED' ? 'selected' : '' }}>Belum Hadir</option>
                </select>
            </div>

            <!-- Filter Status Pembayaran -->
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Status Pembayaran</label>
                <select name="payment_status" onchange="this.form.submit()" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-xs font-medium focus:outline-none focus:border-yogya-red">
                    <option value="ALL" {{ (!$paymentStatus || $paymentStatus === 'ALL') ? 'selected' : '' }}>Semua Status Bayar</option>
                    <option value="pending" {{ $paymentStatus === 'pending' ? 'selected' : '' }}>Pending (Perlu Verifikasi)</option>
                    <option value="verified" {{ $paymentStatus === 'verified' ? 'selected' : '' }}>Lunas / Terverifikasi</option>
                    <option value="free" {{ $paymentStatus === 'free' ? 'selected' : '' }}>Gratis</option>
                    <option value="rejected" {{ $paymentStatus === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>

            <!-- Pencarian -->
            <div class="{{ $selectedEvent ? 'lg:col-span-2' : '' }}">
                <label class="block text-xs font-medium text-gray-600 mb-1">Cari Peserta</label>
                <div class="relative">
                    <input type="text" name="q" value="{{ $search }}" placeholder="Ketik nama / no WhatsApp / kode tiket..."
                           class="w-full pl-8 pr-3 py-2 bg-white border border-gray-300 rounded-md text-xs focus:outline-none focus:border-yogya-red">
                    <i class="fa-solid fa-magnifying-glass absolute left-2.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                </div>
            </div>
        </form>
    </div>

    <!-- Section 4: Tabel Pendaftaran -->
    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
        <div class="p-3.5 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs text-gray-500">
            <div class="flex items-center gap-2">
                @if($selectedEvent)
                    <span class="font-semibold text-gray-900 flex items-center gap-1.5">
                        <i class="fa-solid fa-folder-open text-yogya-red"></i>
                        <span>Peserta: {{ $selectedEvent->title }}</span>
                    </span>
                    <span class="text-gray-300">|</span>
                @endif
                <span>Menampilkan <strong class="text-gray-900">{{ $registrations->total() }}</strong> data peserta</span>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.registrations.export', ['event_id' => $eventId]) }}" class="bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 px-2.5 py-1.5 rounded-md font-semibold flex items-center gap-1.5 text-[11px] transition-colors">
                    <i class="fa-solid fa-file-excel text-yogya-green"></i> Export Excel (.xlsx)
                </a>
                <a href="{{ route('admin.scan') }}" class="bg-yogya-green hover:bg-yogya-greendark text-white px-3 py-1.5 rounded-md font-semibold flex items-center gap-1.5 text-[11px] transition-colors">
                    <i class="fa-solid fa-qrcode"></i> Buka Scanner Kamera
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-50 text-gray-600 font-semibold text-[11px] border-b border-gray-200">
                    <tr>
                        <th class="p-3">Kode Tiket</th>
                        <th class="p-3">Identitas Peserta</th>
                        @if(!$selectedEvent)
                            <th class="p-3">Wadah Kegiatan</th>
                        @endif
                        <th class="p-3">Informasi Khusus</th>
                        <th class="p-3">Status Bayar & Bukti</th>
                        <th class="p-3">Kehadiran</th>
                        <th class="p-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($registrations as $reg)
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                            <!-- Kode Tiket -->
                            <td class="p-3">
                                <a href="{{ route('tickets.show', $reg->reg_code) }}" target="_blank" class="font-mono font-bold text-gray-900 hover:text-yogya-red underline">
                                    {{ $reg->reg_code }}
                                </a>
                                <div class="text-[10px] text-gray-400">{{ $reg->created_at->format('d/m/Y H:i') }}</div>
                            </td>

                            <!-- Identitas Peserta -->
                            <td class="p-3">
                                <div class="font-semibold text-gray-900 text-sm">{{ $reg->participant->name }}</div>
                                <div class="text-gray-500 flex items-center gap-2 mt-0.5 text-[11px]">
                                    <span><i class="fa-brands fa-whatsapp text-yogya-green"></i> {{ $reg->participant->phone }}</span>
                                    <span>•</span>
                                    <span class="text-gray-400 truncate max-w-[140px]">{{ $reg->participant->email }}</span>
                                </div>
                                @if($reg->participant->institution)
                                    <div class="text-[10px] text-gray-500 mt-0.5">
                                        <i class="fa-solid fa-school text-gray-400 mr-1"></i>{{ $reg->participant->institution }}
                                    </div>
                                @endif
                                @if(!empty($reg->award_title))
                                    <div class="mt-1">
                                        <span class="inline-flex items-center gap-1 bg-amber-50 text-amber-900 border border-amber-300 px-2 py-0.5 rounded text-[10px] font-bold">
                                            <i class="fa-solid fa-trophy text-amber-600"></i> {{ $reg->award_title }}
                                        </span>
                                    </div>
                                @endif
                            </td>

                            <!-- Wadah Kegiatan (hanya saat melihat semua event) -->
                            @if(!$selectedEvent)
                                <td class="p-3 max-w-[180px]">
                                    <a href="{{ route('admin.registrations.index', ['event_id' => $reg->event->id]) }}" class="font-semibold text-gray-900 hover:text-yogya-red line-clamp-1 flex items-center gap-1">
                                        <i class="fa-solid fa-folder text-[10px] text-gray-400"></i>
                                        <span>{{ $reg->event->title }}</span>
                                    </a>
                                    <div class="text-[10px] text-gray-400">{{ $reg->event->formatted_date }}</div>
                                </td>
                            @endif

                            <!-- Informasi Khusus (Custom Fields: Kategori, Usia, dll) -->
                            <td class="p-3">
                                @if(!empty($reg->custom_data))
                                    <div class="flex flex-wrap gap-1">
                                        @foreach($reg->custom_data as $k => $v)
                                            <span class="bg-gray-100 text-gray-800 text-[10px] px-2 py-0.5 rounded-md border border-gray-200 font-medium">
                                                <span class="text-gray-500">{{ ucwords(str_replace('_', ' ', $k)) }}:</span> <strong>{{ $v }}</strong>
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-gray-400 text-[11px]">-</span>
                                @endif
                            </td>

                            <!-- Status Bayar & Bukti Transfer -->
                            <td class="p-3">
                                @if($reg->payment_status === 'free')
                                    <span class="bg-gray-100 text-gray-700 px-2 py-0.5 rounded-md font-semibold text-[10px]">Gratis</span>
                                @elseif($reg->payment_status === 'verified')
                                    <span class="bg-green-100 text-green-800 px-2 py-0.5 rounded-md font-semibold text-[10px] flex items-center gap-1 w-fit">
                                        <i class="fa-solid fa-circle-check"></i> Lunas
                                    </span>
                                @elseif($reg->payment_status === 'pending')
                                    <span class="bg-orange-100 text-orange-800 px-2 py-0.5 rounded-md font-semibold text-[10px] flex items-center gap-1 w-fit">
                                        <i class="fa-solid fa-clock"></i> Perlu Verifikasi
                                    </span>
                                @else
                                    <span class="bg-red-100 text-red-800 px-2 py-0.5 rounded-md font-semibold text-[10px]">
                                        Ditolak
                                    </span>
                                @endif

                                @if($reg->payment_proof_src)
                                    <div class="mt-1">
                                        <button type="button" onclick="openProofModal('{{ $reg->id }}', '{{ $reg->participant->name }}', '{{ $reg->payment_proof_src }}', '{{ $reg->payment_status }}')"
                                                class="text-[11px] font-semibold text-gray-700 hover:text-yogya-red underline flex items-center gap-1">
                                            <i class="fa-solid fa-receipt"></i> Periksa Bukti
                                        </button>
                                    </div>
                                @endif
                            </td>

                            <!-- Kehadiran (Check-in) -->
                            <td class="p-3">
                                @if($reg->is_checked_in)
                                    <span class="bg-green-50 text-yogya-green border border-green-200 px-2.5 py-1 rounded-md font-semibold text-[10px] flex items-center gap-1 w-fit">
                                        <i class="fa-solid fa-check-double"></i> Hadir ({{ optional($reg->checked_in_at)->format('H:i') }} WIB)
                                    </span>
                                @else
                                    <span class="bg-gray-100 text-gray-600 px-2.5 py-1 rounded-md font-semibold text-[10px] flex items-center gap-1 w-fit">
                                        <i class="fa-regular fa-clock"></i> Belum Hadir
                                    </span>
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td class="p-3 text-right space-x-1">
                                <!-- Tombol Tentukan Juara -->
                                <button type="button" onclick="openAwardModal('{{ $reg->id }}', '{{ addslashes($reg->participant->name ?? 'Peserta') }}', '{{ addslashes($reg->award_title ?? '') }}')"
                                        title="{{ !empty($reg->award_title) ? 'Ubah Predikat Juara (' . $reg->award_title . ')' : 'Tetapkan Sebagai Juara / Pemenang' }}"
                                        class="inline-block p-1.5 rounded-md transition-colors {{ !empty($reg->award_title) ? 'bg-amber-100 text-amber-800 hover:bg-amber-200' : 'bg-gray-100 text-gray-700 hover:bg-amber-50 hover:text-amber-700' }}">
                                    <i class="fa-solid fa-trophy text-xs"></i>
                                </button>

                                @if($reg->certificate && $reg->event && $reg->event->certificate_ready && $reg->certificate->whatsapp_share_url)
                                    <!-- Kirim Sertifikat via WhatsApp -->
                                    <a href="{{ $reg->certificate->whatsapp_share_url }}" target="_blank" title="Kirim Sertifikat via WhatsApp"
                                       class="inline-block p-1.5 rounded-md bg-yellow-50 text-gray-800 hover:bg-yogya-yellow transition-colors">
                                        <i class="fa-solid fa-award text-xs"></i>
                                    </a>
                                @endif
                                <!-- Kirim Tiket via WhatsApp -->
                                <a href="{{ $reg->whatsapp_share_url }}" target="_blank" title="Kirim Tiket / Notifikasi WhatsApp"
                                   class="inline-block p-1.5 rounded-md bg-green-50 text-yogya-green hover:bg-yogya-green hover:text-white transition-colors">
                                    <i class="fa-brands fa-whatsapp text-xs"></i>
                                </a>

                                <!-- Form Check-in -->
                                <form id="checkin_form_{{ $reg->id }}" action="{{ route('admin.registrations.checkin', $reg->id) }}" method="POST" class="inline">
                                    @csrf
                                    @if($reg->is_checked_in)
                                        <button type="button" onclick="confirmCancelCheckin('{{ $reg->id }}', '{{ addslashes($reg->participant->name ?? 'Peserta') }}')"
                                                title="Batalkan Kehadiran"
                                                class="p-1.5 rounded-md transition-colors bg-orange-50 text-orange-700 hover:bg-yogya-orange hover:text-white">
                                            <i class="fa-solid text-xs fa-rotate-left"></i>
                                        </button>
                                    @else
                                        <button type="button" onclick="confirmMarkCheckin('{{ $reg->id }}', '{{ addslashes($reg->participant->name ?? 'Peserta') }}')"
                                                title="Tandai Hadir Langsung"
                                                class="p-1.5 rounded-md transition-colors bg-green-50 text-yogya-green hover:bg-yogya-green hover:text-white">
                                            <i class="fa-solid text-xs fa-user-check"></i>
                                        </button>
                                    @endif
                                </form>

                                <!-- Form Hapus -->
                                <form id="delete_reg_form_{{ $reg->id }}" action="{{ route('admin.registrations.destroy', $reg->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDeleteReg('{{ $reg->id }}', '{{ addslashes($reg->participant->name ?? 'Peserta') }}', '{{ $reg->reg_code }}')"
                                            title="Hapus Data Pendaftaran" class="p-1.5 rounded-md bg-gray-100 text-gray-500 hover:bg-yogya-red hover:text-white transition-colors">
                                        <i class="fa-solid fa-trash-can text-xs"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $selectedEvent ? 6 : 7 }}" class="p-8 text-center text-gray-400">
                                <div class="py-4">
                                    <i class="fa-solid fa-inbox text-3xl text-gray-300 mb-2"></i>
                                    <p class="font-semibold text-gray-600">Belum ada peserta terdaftar di wadah ini.</p>
                                    <p class="text-xs text-gray-400 mt-1">Peserta yang mendaftar akan otomatis muncul di sini.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($registrations->hasPages())
            <div class="p-3 border-t border-gray-200">
                {{ $registrations->links() }}
            </div>
        @endif
    </div>

</div>

<!-- Modal Bukti Pembayaran -->
<div id="proof_modal" class="hidden fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg max-w-lg w-full overflow-hidden border border-gray-200">
        <div class="p-4 border-b border-gray-200 flex items-center justify-between">
            <h3 class="font-semibold text-sm text-gray-900 flex items-center gap-2">
                <i class="fa-solid fa-receipt text-gray-500"></i>
                <span id="proof_modal_title">Bukti Transfer</span>
            </h3>
            <button onclick="closeProofModal()" class="text-gray-400 hover:text-gray-700 text-lg">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="p-4 bg-gray-100 text-center max-h-96 overflow-y-auto">
            <img id="proof_modal_img" src="" alt="Bukti Transfer" class="max-h-80 mx-auto rounded-md border border-gray-300">
        </div>

        <div class="p-4 bg-white border-t border-gray-200">
            <div class="text-xs text-gray-500 mb-4 text-center">
                Periksa keabsahan transfer bank / bukti transaksi QRIS sebelum memverifikasi.
            </div>

            <form id="proof_action_form" action="" method="POST" class="grid grid-cols-2 gap-3">
                @csrf
                <input type="hidden" name="action" id="proof_action_input" value="">
                <button type="button" onclick="confirmRejectPayment()" class="w-full bg-white hover:bg-red-50 text-yogya-red border border-red-300 font-semibold text-xs py-2.5 rounded-md transition-colors">
                    <i class="fa-solid fa-ban mr-1"></i> Tolak Pembayaran
                </button>
                <button type="button" onclick="confirmApprovePayment()" class="w-full bg-yogya-green hover:bg-yogya-greendark text-white font-semibold text-xs py-2.5 rounded-md transition-colors">
                    <i class="fa-solid fa-check-double mr-1"></i> Setujui & Verifikasi
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Modal Penetapan Juara / Penghargaan -->
<div id="award_modal" class="hidden fixed inset-0 z-50 bg-black/50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg max-w-md w-full overflow-hidden border border-gray-200 shadow-lg">
        <div class="p-4 border-b border-gray-200 flex items-center justify-between bg-amber-50">
            <h3 class="font-bold text-sm text-amber-900 flex items-center gap-2">
                <i class="fa-solid fa-trophy text-amber-600"></i>
                <span id="award_modal_title">Tetapkan Predikat Juara</span>
            </h3>
            <button type="button" onclick="closeAwardModal()" class="text-gray-400 hover:text-gray-700 text-lg">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="award_form" action="" method="POST" class="p-5 space-y-4">
            @csrf
            <div>
                <p class="text-xs text-gray-600">
                    Pilih atau tulis predikat juara untuk peserta: <strong id="award_participant_name" class="text-gray-900"></strong>.
                </p>
            </div>

            <!-- Preset Buttons -->
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1.5">Pilihan Cepat (Preset):</label>
                <div class="flex flex-wrap gap-1.5">
                    <button type="button" onclick="setAwardPreset('JUARA 1')" class="px-2.5 py-1 bg-amber-100 hover:bg-amber-200 text-amber-900 rounded text-xs font-bold transition-colors">Juara 1</button>
                    <button type="button" onclick="setAwardPreset('JUARA 2')" class="px-2.5 py-1 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded text-xs font-bold transition-colors">Juara 2</button>
                    <button type="button" onclick="setAwardPreset('JUARA 3')" class="px-2.5 py-1 bg-orange-100 hover:bg-orange-200 text-orange-900 rounded text-xs font-bold transition-colors">Juara 3</button>
                    <button type="button" onclick="setAwardPreset('JUARA HARAPAN 1')" class="px-2 py-1 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded text-xs font-medium transition-colors">Harapan 1</button>
                    <button type="button" onclick="setAwardPreset('JUARA HARAPAN 2')" class="px-2 py-1 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded text-xs font-medium transition-colors">Harapan 2</button>
                    <button type="button" onclick="setAwardPreset('JUARA HARAPAN 3')" class="px-2 py-1 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded text-xs font-medium transition-colors">Harapan 3</button>
                    <button type="button" onclick="setAwardPreset('JUARA FAVORIT')" class="px-2 py-1 bg-purple-100 hover:bg-purple-200 text-purple-900 rounded text-xs font-bold transition-colors">Favorit</button>
                </div>
            </div>

            <!-- Custom Input -->
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">
                    Teks Predikat / Gelar Juara:
                </label>
                <input type="text" id="award_title_input" name="award_title" placeholder="Contoh: JUARA 1 LOMBA MEWARNAI"
                       class="w-full px-3 py-2 bg-white text-gray-900 border border-gray-300 rounded-md text-sm font-bold uppercase focus:outline-none focus:border-yogya-red">
                <span class="text-[11px] text-gray-500 block mt-1">Kosongkan jika ingin mengembalikan status menjadi peserta biasa.</span>
            </div>

            <!-- Action buttons -->
            <div class="pt-2 flex items-center justify-between gap-2 border-t border-gray-100">
                <button type="button" onclick="clearAwardTitle()" class="text-xs text-red-600 hover:underline font-semibold">
                    <i class="fa-solid fa-eraser mr-1"></i> Hapus Predikat
                </button>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="closeAwardModal()" class="px-3 py-2 bg-white border border-gray-300 text-gray-700 rounded-md text-xs font-semibold hover:bg-gray-50 transition-colors">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 bg-yogya-green hover:bg-yogya-greendark text-white rounded-md text-xs font-bold transition-colors flex items-center gap-1.5">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Juara
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    let currentProofParticipantName = '';

    function openProofModal(regId, name, imgSrc, status) {
        currentProofParticipantName = name;
        document.getElementById('proof_modal_title').innerText = 'Bukti Pembayaran: ' + name;
        document.getElementById('proof_modal_img').src = imgSrc;
        document.getElementById('proof_action_form').action = '/admin/registrations/' + regId + '/payment';
        document.getElementById('proof_modal').classList.remove('hidden');
    }

    function closeProofModal() {
        document.getElementById('proof_modal').classList.add('hidden');
    }

    // Modal Penetapan Juara
    function openAwardModal(regId, name, currentAward) {
        document.getElementById('award_participant_name').innerText = name;
        document.getElementById('award_title_input').value = currentAward || '';
        document.getElementById('award_form').action = '/admin/registrations/' + regId + '/award';
        document.getElementById('award_modal').classList.remove('hidden');
    }

    function closeAwardModal() {
        document.getElementById('award_modal').classList.add('hidden');
    }

    function setAwardPreset(val) {
        const input = document.getElementById('award_title_input');
        if (input) {
            input.value = val;
            input.focus();
        }
    }

    function clearAwardTitle() {
        const input = document.getElementById('award_title_input');
        if (input) {
            input.value = '';
            input.focus();
        }
    }

    function confirmDeleteReg(id, name, code) {
        showConfirmModal({
            title: 'Hapus Peserta?',
            message: `Apakah Anda yakin ingin menghapus data pendaftaran <strong>"${name}"</strong> (${code})?<br><span class="text-yogya-red font-semibold text-[11px] mt-1 block">Tiket dan data presensi peserta ini akan dihapus permanen. Sertifikat yang sudah terbit tetap berlaku.</span>`,
            type: 'danger',
            icon: 'fa-solid fa-user-xmark',
            confirmText: 'Ya, Hapus Peserta',
            cancelText: 'Batal',
            onConfirm: () => {
                document.getElementById('delete_reg_form_' + id).submit();
            }
        });
    }

    function confirmCancelCheckin(id, name) {
        showConfirmModal({
            title: 'Batalkan Presensi?',
            message: `Status kehadiran untuk <strong>"${name}"</strong> akan dikembalikan menjadi <em>Belum Hadir</em>.`,
            type: 'warning',
            icon: 'fa-solid fa-rotate-left',
            confirmText: 'Ya, Batalkan Hadir',
            cancelText: 'Batal',
            onConfirm: () => {
                document.getElementById('checkin_form_' + id).submit();
            }
        });
    }

    function confirmMarkCheckin(id, name) {
        showConfirmModal({
            title: 'Tandai Hadir?',
            message: `Tandai <strong>"${name}"</strong> sebagai hadir / check-in sekarang secara manual?`,
            type: 'success',
            icon: 'fa-solid fa-user-check',
            confirmText: 'Ya, Tandai Hadir',
            cancelText: 'Batal',
            onConfirm: () => {
                document.getElementById('checkin_form_' + id).submit();
            }
        });
    }

    function confirmRejectPayment() {
        showConfirmModal({
            title: 'Tolak Pembayaran?',
            message: `Tolak bukti pembayaran peserta <strong>"${currentProofParticipantName}"</strong>?<br><span class="text-orange-700 font-semibold text-[11px] mt-1 block">Peserta perlu mengunggah ulang bukti transfer yang sah.</span>`,
            type: 'danger',
            icon: 'fa-solid fa-ban',
            confirmText: 'Ya, Tolak Pembayaran',
            cancelText: 'Kembali',
            onConfirm: () => {
                document.getElementById('proof_action_input').value = 'reject';
                document.getElementById('proof_action_form').submit();
            }
        });
    }

    function confirmApprovePayment() {
        showConfirmModal({
            title: 'Setujui Pembayaran?',
            message: `Verifikasi & nyatakan lunas pembayaran peserta <strong>"${currentProofParticipantName}"</strong>?<br><span class="text-yogya-green font-semibold text-[11px] mt-1 block">E-Tiket peserta akan langsung aktif untuk di-scan.</span>`,
            type: 'success',
            icon: 'fa-solid fa-check-double',
            confirmText: 'Ya, Setujui Lunas',
            cancelText: 'Batal',
            onConfirm: () => {
                document.getElementById('proof_action_input').value = 'approve';
                document.getElementById('proof_action_form').submit();
            }
        });
    }

    function toggleWadahTimerPanel() {
        const panel = document.getElementById('wadah_timer_panel');
        const chevron = document.getElementById('wadah_panel_chevron');
        if (panel) {
            panel.classList.toggle('hidden');
            if (chevron) {
                chevron.classList.toggle('rotate-180');
            }
        }
    }

    function handleWadahTimerToggle(checkbox) {
        const isChecked = checkbox.checked;
        const panel = document.getElementById('wadah_timer_panel');
        const label = document.getElementById('wadah_timer_toggle_label');
        const chevron = document.getElementById('wadah_panel_chevron');

        if (!isChecked) {
            showConfirmModal({
                title: 'Nonaktifkan Timer Otomatis?',
                message: 'Apakah Anda yakin ingin menonaktifkan timer otomatis event ini?<br><span class="text-gray-600 font-semibold text-[11px] mt-1 block">Jadwal buka & tutup akan dihapus sehingga pendaftaran langsung terbuka normal tanpa batas waktu.</span>',
                type: 'warning',
                icon: 'fa-solid fa-power-off',
                confirmText: 'Ya, Nonaktifkan Timer',
                cancelText: 'Batal',
                onConfirm: () => {
                    document.getElementById('wadah_toggle_off_form').submit();
                },
                onCancel: () => {
                    checkbox.checked = true;
                }
            });
        } else {
            if (label) {
                label.textContent = 'AKTIF';
                label.className = 'text-xs font-bold text-yogya-green';
            }
            if (panel && panel.classList.contains('hidden')) {
                panel.classList.remove('hidden');
                if (chevron) chevron.classList.add('rotate-180');
            }
            const opensInput = document.getElementById('input_reg_opens_at');
            if (opensInput) {
                opensInput.focus();
            }
        }
    }

    function confirmResetWadahTimer() {
        showConfirmModal({
            title: 'Reset & Matikan Timer?',
            message: 'Jadwal buka dan tutup otomatis akan dihapus. Pendaftaran event ini akan langsung dibuka normal tanpa hitung mundur.',
            type: 'danger',
            icon: 'fa-solid fa-rotate-left',
            confirmText: 'Ya, Reset Timer',
            cancelText: 'Batal',
            onConfirm: () => {
                document.getElementById('wadah_toggle_off_form').submit();
            }
        });
    }
</script>
@endpush
@endsection
