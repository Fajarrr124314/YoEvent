@extends('layouts.app')

@section('title', $event->title . ' - Yogya Grand Karawang')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-xs text-gray-500 mb-6">
        <a href="{{ route('home') }}" class="hover:text-yogya-red transition-colors"><i class="fa-solid fa-house"></i> Beranda</a>
        <i class="fa-solid fa-chevron-right text-[10px]"></i>
        <span>Katalog Event</span>
        <i class="fa-solid fa-chevron-right text-[10px]"></i>
        <span class="text-gray-900 font-semibold truncate">{{ $event->title }}</span>
    </nav>

    <!-- Two-Column Layout (Details on Left, Inline Registration on Right) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <!-- Left Column: Event Information (Col 7) -->
        <div class="lg:col-span-7 space-y-6">

            <!-- Banner Container -->
            <div class="bg-white rounded-lg overflow-hidden border border-gray-200 shadow-sm relative">
                <img src="{{ $event->banner_src }}" alt="{{ $event->title }}" class="w-full h-auto max-h-96 object-cover">
                <div class="absolute top-4 left-4 bg-gray-900 text-white text-xs font-bold px-3 py-1.5 rounded-lg ">
                    {{ $event->category }}
                </div>
                <div class="absolute top-4 right-4 text-xs font-bold px-3 py-1.5 rounded-lg shadow-sm
 @if($event->status === 'COMPLETED') bg-gray-700 text-white
 @elseif($event->available_quota <= 0) bg-yogya-red text-white
 @elseif($event->registration_state === 'UPCOMING_OPEN') bg-yogya-orange text-white
 @elseif($event->registration_state === 'CLOSED') bg-gray-600 text-white
 @elseif($event->status === 'ONGOING') bg-gray-700 text-white
 @else bg-yogya-green text-white @endif">
                    @if($event->status === 'COMPLETED') Telah Selesai
                    @elseif($event->available_quota <= 0) Kuota Penuh
                    @elseif($event->registration_state === 'UPCOMING_OPEN') Segera Dibuka
                    @elseif($event->registration_state === 'CLOSED') Pendaftaran Ditutup
                    @elseif($event->status === 'ONGOING') Sedang Berlangsung
                    @else Pendaftaran Dibuka @endif
                </div>
            </div>

            <!-- Title & Quick Info Card -->
            <div class="bg-white rounded-lg p-6 sm:p-8 border border-gray-200 shadow-sm">
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-4 leading-tight">
                    {{ $event->title }}
                </h1>

                <!-- Highlights Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-gray-100 text-sm">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-md bg-red-50 text-yogya-red flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-calendar-day"></i>
                        </div>
                        <div>
                            <div class="text-xs text-gray-400 font-medium">Hari & Tanggal</div>
                            <div class="font-bold text-gray-900">{{ $event->formatted_date }}</div>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-md bg-green-50 text-yogya-green flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-clock"></i>
                        </div>
                        <div>
                            <div class="text-xs text-gray-400 font-medium">Waktu Pelaksanaan</div>
                            <div class="font-bold text-gray-900">{{ $event->start_time }} - {{ $event->end_time }}</div>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 sm:col-span-2">
                        <div class="w-10 h-10 rounded-md bg-gray-100 text-gray-700 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-location-dot text-yogya-red"></i>
                        </div>
                        <div>
                            <div class="text-xs text-gray-400 font-medium">Lokasi Pelaksanaan</div>
                            <div class="font-bold text-gray-900">{{ $event->location }}</div>
                            <div class="text-xs text-gray-500">Yogya Grand Karawang, Jl. Kertabumi No. 43 Karawang Kulon</div>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-md bg-orange-50 text-orange-600 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-ticket"></i>
                        </div>
                        <div>
                            <div class="text-xs text-gray-400 font-medium">Biaya Registrasi</div>
                            <div class="font-bold text-lg {{ $event->is_paid ? 'text-gray-900' : 'text-yogya-green' }}">
                                {{ $event->formatted_price }}
                            </div>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-md bg-gray-100 text-gray-700 flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <div>
                            <div class="text-xs text-gray-400 font-medium">Sisa Kuota Pendaftar</div>
                            <div class="font-bold text-gray-900">{{ $event->available_quota }} dari {{ $event->quota }} Kursi</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="bg-white rounded-lg p-6 sm:p-8 border border-gray-200 shadow-sm">
                <h2 class="text-lg font-bold text-gray-900 mb-4 pb-2 border-b border-gray-100 flex items-center gap-2">
                    <i class="fa-solid fa-circle-info text-yogya-red"></i> Deskripsi Kegiatan
                </h2>
                <div class="prose max-w-none text-sm text-gray-700 leading-relaxed space-y-3">
                    {!! nl2br(e($event->description)) !!}
                </div>
            </div>

            <!-- Benefits & Terms -->
            @if(!empty($event->benefits) || !empty($event->terms))
                <div class="bg-white rounded-lg p-6 sm:p-8 border border-gray-200 shadow-sm space-y-6">
                    @if(!empty($event->benefits))
                        <div>
                            <h3 class="text-base font-bold text-gray-900 mb-3 flex items-center gap-2">
                                <i class="fa-solid fa-gift text-yogya-green"></i> Fasilitas & Keuntungan Peserta
                            </h3>
                            <ul class="space-y-2 text-sm text-gray-700">
                                @foreach($event->benefits as $ben)
                                    <li class="flex items-start gap-2.5">
                                        <i class="fa-solid fa-circle-check text-yogya-green mt-1 text-xs"></i>
                                        <span>{{ $ben }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(!empty($event->terms))
                        <div class="pt-4 border-t border-gray-100">
                            <h3 class="text-base font-bold text-gray-900 mb-3 flex items-center gap-2">
                                <i class="fa-solid fa-list-check text-yogya-red"></i> Syarat & Ketentuan
                            </h3>
                            <ul class="space-y-2 text-sm text-gray-600">
                                @foreach($event->terms as $term)
                                    <li class="flex items-start gap-2.5">
                                        <i class="fa-solid fa-circle-chevron-right text-gray-400 mt-1 text-xs"></i>
                                        <span>{{ $term }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Organizer Contact -->
            @if($event->organizer_contact)
                <div class="bg-red-50 border border-red-200 rounded-lg p-5 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-md bg-yogya-red text-white flex items-center justify-center">
                            <i class="fa-solid fa-headset"></i>
                        </div>
                        <div>
                            <div class="text-xs text-gray-500 font-semibold">Kontak Informasi Panitia</div>
                            <div class="text-sm font-bold text-gray-900">{{ $event->organizer_contact }}</div>
                        </div>
                    </div>
                </div>
            @endif

        </div>

        <!-- Right Column: INLINE Non-Floating Registration Form (Col 5) -->
        <div class="lg:col-span-5">
            <div class="bg-white rounded-lg border-2 border-gray-200 p-6 sm:p-7 sticky top-28">

                <!-- Header Form -->
                <div class="mb-5 pb-4 border-b border-gray-100">
                    <div class="inline-flex items-center gap-1.5 bg-green-50 text-yogya-green px-2.5 py-1 rounded text-xs font-bold mb-2">
                        <i class="fa-solid fa-id-card"></i> Formulir Resmi
                    </div>
                    <h2 class="text-xl font-bold text-gray-900">Pendaftaran Peserta</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Isi data diri dengan benar untuk penerbitan e-tiket & sertifikat.</p>
                </div>

                @if($event->status === 'COMPLETED')
                    <div class="bg-gray-100 border border-gray-300 rounded-lg p-6 text-center">
                        <i class="fa-solid fa-flag-checkered text-3xl text-gray-400 mb-2"></i>
                        <h3 class="font-bold text-gray-800 text-sm">Event Telah Selesai</h3>
                        <p class="text-xs text-gray-500 mt-1 mb-4">Pendaftaran untuk kegiatan ini telah resmi ditutup.</p>
                        <a href="{{ route('certificates.search') }}" class="inline-block bg-yogya-green text-white text-xs font-bold px-4 py-2.5 rounded-lg">
                            Cek Sertifikat Peserta
                        </a>
                    </div>
                @elseif($event->available_quota <= 0)
                    <div class="bg-red-50 border border-red-200 rounded-lg p-6 text-center">
                        <i class="fa-solid fa-triangle-exclamation text-3xl text-yogya-red mb-2"></i>
                        <h3 class="font-bold text-yogya-red text-sm">Kuota Peserta Penuh</h3>
                        <p class="text-xs text-gray-600 mt-1">Seluruh kuota sebanyak {{ $event->quota }} peserta telah terisi.</p>
                    </div>
                @elseif($event->registration_state === 'UPCOMING_OPEN')
                    <!-- Card Segera Dibuka dengan Hitung Mundur -->
                    <div class="p-6 rounded-lg bg-orange-50 border-2 border-orange-300 text-center "
                         data-countdown="{{ $event->countdown_target['datetime'] }}"
                         data-countdown-type="opens">
                        <div class="w-14 h-14 rounded-lg bg-orange-100 text-orange-700 border border-orange-200 flex items-center justify-center text-2xl mx-auto mb-3 ">
                            <i class="fa-solid fa-hourglass-start "></i>
                        </div>
                        <span class="inline-block px-3 py-1 bg-orange-200 text-orange-900 rounded-md text-[11px] font-bold mb-2">
                            Pendaftaran Belum Dibuka
                        </span>
                        <h3 class="text-base font-bold text-gray-900">Pendaftaran Dibuka Dalam:</h3>
                        <p class="text-xs text-orange-800 mt-1 mb-4 leading-relaxed">
                            Jadwal resmi dibuka pada:<br>
                            <strong class="font-bold text-gray-900">{{ $event->countdown_target['formatted'] }}</strong>
                        </p>

                        <!-- Large Countdown Boxes -->
                        <div class="grid grid-cols-4 gap-2 text-center max-w-xs mx-auto mb-4">
                            <div class="bg-white rounded-md p-2.5 border border-orange-200 ">
                                <span class="block text-2xl font-bold text-gray-900 countdown-days font-mono">00</span>
                                <span class="text-[9px] font-bold text-gray-500 ">Hari</span>
                            </div>
                            <div class="bg-white rounded-md p-2.5 border border-orange-200 ">
                                <span class="block text-2xl font-bold text-gray-900 countdown-hours font-mono">00</span>
                                <span class="text-[9px] font-bold text-gray-500 ">Jam</span>
                            </div>
                            <div class="bg-white rounded-md p-2.5 border border-orange-200 ">
                                <span class="block text-2xl font-bold text-gray-900 countdown-minutes font-mono">00</span>
                                <span class="text-[9px] font-bold text-gray-500 ">Menit</span>
                            </div>
                            <div class="bg-white rounded-md p-2.5 border border-orange-200 ">
                                <span class="block text-2xl font-bold text-orange-600 countdown-seconds font-mono">00</span>
                                <span class="text-[9px] font-bold text-gray-500 ">Detik</span>
                            </div>
                        </div>

                        <div class="text-[11px] text-orange-900 bg-white rounded-md p-2.5 border border-orange-100 flex items-center justify-center gap-1.5">
                            <i class="fa-solid fa-arrows-rotate animate-spin text-orange-600" style="animation-duration: 3s;"></i>
                            <span>Formulir akan otomatis aktif saat hitung mundur selesai.</span>
                        </div>
                    </div>
                @elseif($event->registration_state === 'CLOSED')
                    <!-- Card Pendaftaran Ditutup -->
                    <div class="bg-gray-100 border border-gray-300 rounded-lg p-6 text-center">
                        <div class="w-14 h-14 rounded-lg bg-gray-200 text-gray-600 flex items-center justify-center text-2xl mx-auto mb-3">
                            <i class="fa-solid fa-lock"></i>
                        </div>
                        <h3 class="font-bold text-gray-800 text-base">Pendaftaran Telah Ditutup</h3>
                        <p class="text-xs text-gray-600 mt-1 mb-3">Batas waktu pendaftaran untuk kegiatan ini telah berakhir pada:</p>
                        <div class="inline-block px-3 py-1.5 bg-white border border-gray-200 rounded-md text-xs font-mono font-bold text-gray-800 ">
                            {{ optional($event->registration_closes_at)->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i') }} WIB
                        </div>
                        <p class="text-[11px] text-gray-500 mt-4">Nantikan event seru lainnya di Yogya Grand Karawang!</p>
                    </div>
                @else
                    @guest
                        {{-- User belum login: tampilkan panel login --}}
                        <div class="text-center space-y-5 py-4">
                            <div class="w-16 h-16 rounded-md bg-red-50 text-yogya-red flex items-center justify-center mx-auto text-2xl">
                                <i class="fa-solid fa-right-to-bracket"></i>
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-gray-900 mb-1">Masuk untuk Mendaftar</h3>
                                <p class="text-xs text-gray-500 leading-relaxed">Untuk mendaftar event ini, silakan masuk terlebih dahulu menggunakan akun Google kamu. Tiket & sertifikat akan otomatis tersimpan di akunmu.</p>
                            </div>

                            <a href="{{ route('user.google.redirect') }}"
                               class="w-full flex items-center justify-center gap-3 bg-white hover:bg-gray-50 border-2 border-gray-300 text-gray-800 py-3.5 px-4 rounded-md font-bold text-sm transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" class="w-5 h-5 shrink-0">
                                    <path fill="#FFC107" d="M43.6 20.1H42V20H24v8h11.3C33.9 32.7 29.4 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.2 8 3l5.7-5.7C34 6 29.3 4 24 4 13 4 4 13 4 24s9 20 20 20 20-9 20-20c0-1.3-.2-2.6-.4-3.9z"/>
                                    <path fill="#FF3D00" d="M6.3 14.7l6.6 4.8C14.4 16 18.8 13 24 13c3.1 0 5.8 1.2 8 3l5.7-5.7C34 6 29.3 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"/>
                                    <path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.3 35.1 26.8 36 24 36c-5.4 0-9.9-3.3-11.3-8l-6.5 5C9.5 39.6 16.2 44 24 44z"/>
                                    <path fill="#1976D2" d="M43.6 20.1H42V20H24v8h11.3c-.8 2.2-2.2 4.2-4.1 5.6l6.2 5.2C36.9 39.3 44 34 44 24c0-1.3-.2-2.6-.4-3.9z"/>
                                </svg>
                                Masuk dengan Google
                            </a>

                            <div class="bg-gray-50 border border-gray-200 rounded-md p-3 space-y-2">
                                <div class="flex items-start gap-2 text-[11px] text-gray-600">
                                    <i class="fa-solid fa-circle-check text-yogya-green mt-0.5"></i>
                                    <span>Tiket & sertifikat otomatis muncul di menu <strong>Tiket Saya</strong></span>
                                </div>
                                <div class="flex items-start gap-2 text-[11px] text-gray-600">
                                    <i class="fa-solid fa-circle-check text-yogya-green mt-0.5"></i>
                                    <span>Data nama & email otomatis terisi dari akun Google</span>
                                </div>
                                <div class="flex items-start gap-2 text-[11px] text-gray-600">
                                    <i class="fa-solid fa-circle-check text-yogya-green mt-0.5"></i>
                                    <span>Mencegah email asal-asalan & data tidak valid</span>
                                </div>
                            </div>
                        </div>
                    @else
                    {{-- User sudah login: tampilkan form pendaftaran --}}

                    <!-- Countdown Urgency Banner jika sedang dibuka dan memiliki batas tutup -->
                    @if($event->countdown_target && $event->countdown_target['type'] === 'closes')
                        <div class="mb-5 p-3.5 rounded-lg bg-red-50 border border-red-200 "
                             data-countdown="{{ $event->countdown_target['datetime'] }}"
                             data-countdown-type="closes">
                            <div class="flex items-center justify-between text-xs font-bold text-red-800 mb-2">
                                <span class="flex items-center gap-1.5 ">
                                    <i class="fa-solid fa-stopwatch text-yogya-red "></i>
                                    Pendaftaran Ditutup Dalam:
                                </span>
                                <span class="text-[10px] text-yogya-red font-medium">{{ $event->countdown_target['formatted'] }}</span>
                            </div>
                            <div class="grid grid-cols-4 gap-2 text-center">
                                <div class="bg-white rounded-md p-2 border border-red-100 ">
                                    <span class="block text-lg font-bold text-gray-900 countdown-days font-mono">00</span>
                                    <span class="text-[9px] font-bold text-gray-400 ">Hari</span>
                                </div>
                                <div class="bg-white rounded-md p-2 border border-red-100 ">
                                    <span class="block text-lg font-bold text-gray-900 countdown-hours font-mono">00</span>
                                    <span class="text-[9px] font-bold text-gray-400 ">Jam</span>
                                </div>
                                <div class="bg-white rounded-md p-2 border border-red-100 ">
                                    <span class="block text-lg font-bold text-gray-900 countdown-minutes font-mono">00</span>
                                    <span class="text-[9px] font-bold text-gray-400 ">Menit</span>
                                </div>
                                <div class="bg-white rounded-md p-2 border border-red-100 ">
                                    <span class="block text-lg font-bold text-yogya-red countdown-seconds font-mono">00</span>
                                    <span class="text-[9px] font-bold text-gray-400 ">Detik</span>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Actual Inline Form -->
                    <form action="{{ route('events.register', $event->slug) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf

                        <!-- Nama Lengkap -->
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">
                                Nama Lengkap Peserta <span class="text-yogya-red">*</span>
                            </label>
                            <input type="text" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" required placeholder="Contoh: Budi Santoso"
                                   class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-yogya-red focus:bg-white @error('name') border-yogya-red @enderror">
                            @error('name')
                                <p class="text-xs text-yogya-red mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email (Terkunci dari Akun Google) -->
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="block text-xs font-bold text-gray-700">
                                    Alamat Email <span class="text-yogya-red">*</span>
                                </label>
                                <span class="text-[10px] text-yogya-green font-semibold bg-green-50 border border-green-200 px-1.5 py-0.5 rounded">
                                    <i class="fa-solid fa-lock text-[9px]"></i> Akun Google
                                </span>
                            </div>
                            <input type="email" name="email" value="{{ auth()->user()->email ?? '' }}" readonly
                                   class="w-full px-3.5 py-2.5 bg-gray-100 border border-gray-300 rounded-md text-sm text-gray-600 cursor-not-allowed focus:outline-none select-none">
                            <span class="block text-[11px] text-gray-500 mt-1">Email dikunci sesuai akun login agar tiket & sertifikat otomatis tersimpan di menu Tiket Saya.</span>
                        </div>

                        <!-- Nomor WhatsApp / HP -->
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">
                                Nomor WhatsApp / HP <span class="text-yogya-red">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 font-bold text-xs">+62 / 0</span>
                                <input type="tel" name="phone" value="{{ old('phone') }}" required placeholder="8123456789"
                                       class="w-full pl-20 pr-3.5 py-2.5 bg-gray-50 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-yogya-red focus:bg-white @error('phone') border-yogya-red @enderror">
                            </div>
                            <span class="text-[11px] text-gray-400">Tiket digital QR akan dikirimkan ke nomor ini.</span>
                            @error('phone')
                                <p class="text-xs text-yogya-red mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Instansi / Komunitas / Sekolah (Opsional) -->
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">
                                Instansi / Sekolah / Komunitas (Opsional)
                            </label>
                            <input type="text" name="institution" value="{{ old('institution') }}" placeholder="Contoh: Umum / SD Karawang 1"
                                   class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-yogya-red focus:bg-white">
                        </div>

                        <!-- Dynamic Configurable Custom Fields -->
                        @if(!empty($event->custom_fields))
                            <div class="pt-3 border-t border-gray-100 space-y-3">
                                <div class="text-xs font-bold text-gray-800 ">
                                    Informasi Khusus Event Ini
                                </div>
                                @foreach($event->custom_fields as $field)
                                    <div>
                                        <label class="block text-xs font-bold text-gray-700 mb-1">
                                            {{ $field['label'] }}
                                            @if(!empty($field['required'])) <span class="text-yogya-red">*</span> @endif
                                        </label>

                                        @if($field['type'] === 'select')
                                            <select name="custom_{{ $field['id'] }}" {{ !empty($field['required']) ? 'required' : '' }}
                                                    class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-yogya-red focus:bg-white">
                                                <option value="">-- Pilih {{ $field['label'] }} --</option>
                                                @foreach($field['options'] ?? [] as $opt)
                                                    <option value="{{ $opt }}" {{ old('custom_' . $field['id']) == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                                @endforeach
                                            </select>
                                        @elseif($field['type'] === 'number')
                                            <input type="number" name="custom_{{ $field['id'] }}" value="{{ old('custom_' . $field['id']) }}" {{ !empty($field['required']) ? 'required' : '' }}
                                                   class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-yogya-red focus:bg-white">
                                        @else
                                            <input type="text" name="custom_{{ $field['id'] }}" value="{{ old('custom_' . $field['id']) }}" {{ !empty($field['required']) ? 'required' : '' }}
                                                   placeholder="Masukkan {{ strtolower($field['label']) }}"
                                                   class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-yogya-red focus:bg-white">
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <!-- Paid Event Section (Upload Bukti Transfer & Info Rekening) -->
                        @if($event->is_paid)
                            <div class="bg-orange-50 border border-orange-200 rounded-md p-4 space-y-3">
                                <div class="flex items-center justify-between text-xs font-bold text-orange-900 border-b border-orange-200 pb-2">
                                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-credit-card"></i> Pembayaran Pendaftaran</span>
                                    <span class="text-sm font-bold text-yogya-red">{{ $event->formatted_price }}</span>
                                </div>

                                @if($event->payment_bank_info)
                                    <div class="text-xs text-gray-700 bg-white p-2.5 rounded-lg border border-orange-100 whitespace-pre-line leading-relaxed font-mono">
                                        {!! nl2br(e($event->payment_bank_info)) !!}
                                    </div>
                                @endif

                                @if($event->payment_instructions)
                                    <p class="text-[11px] text-gray-600 leading-relaxed whitespace-pre-line">
                                        {!! nl2br(e($event->payment_instructions)) !!}
                                    </p>
                                @endif

                                <div>
                                    <label class="block text-xs font-bold text-gray-900 mb-1">
                                        Unggah Foto Bukti Transfer / Struk <span class="text-yogya-red">*</span>
                                    </label>
                                    <input type="file" name="payment_proof" accept="image/*" required
                                           class="w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-yogya-red file:text-white hover:file:bg-yogya-reddark bg-white border border-gray-300 rounded-md p-1.5">
                                    <span class="text-[10px] text-gray-500">Format: JPG, PNG, WEBP (Maksimal 4MB).</span>
                                    @error('payment_proof')
                                        <p class="text-xs text-yogya-red mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        @endif

                        <!-- Submit Button -->
                        <div class="pt-3">
                            <button type="submit" class="w-full bg-yogya-red hover:bg-yogya-reddark text-white py-3.5 px-4 rounded-md font-bold text-sm transition-colors flex items-center justify-center gap-2">
                                <i class="fa-solid fa-ticket"></i>
                                <span>Daftar & Terbitkan E-Tiket</span>
                            </button>
                        </div>

                        <p class="text-[11px] text-gray-400 text-center leading-normal">
                            Dengan mendaftar, Anda menyetujui syarat & ketentuan event Yogya Grand Karawang.
                        </p>
                    </form>
                    @endguest
                @endif

            </div>
        </div>

    </div>
</div>
@endsection

