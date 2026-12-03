@extends('layouts.admin')

@section('title', 'Rekap & Berita Acara - Admin Yogya Grand Karawang')
@section('page_title', 'Rekapitulasi Kehadiran & Berita Acara')

@section('content')
<div class="space-y-6">

    <!-- Top Event Selector & Export Buttons -->
    <div class="bg-white rounded-lg p-5 border border-gray-200 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
        <!-- Event Dropdown -->
        <form action="{{ route('admin.reports.attendance') }}" method="GET" class="flex-1 w-full sm:w-auto">
            <div class="flex items-center gap-2">
                <label class="text-xs font-bold text-gray-700 whitespace-nowrap">Pilih Event:</label>
                <select name="event_id" onchange="this.form.submit()" class="w-full sm:w-80 px-3 py-2 bg-gray-50 border border-gray-300 rounded-md text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-yogya-red">
                    @foreach($events as $evt)
                        <option value="{{ $evt->id }}" {{ optional($selectedEvent)->id == $evt->id ? 'selected' : '' }}>
                            {{ !empty($evt->archived_at) ? '[Arsip] ' : '' }}{{ $evt->title }} ({{ $evt->formatted_date }})
                        </option>
                    @endforeach
                </select>
            </div>
        </form>

        @if($selectedEvent)
            <div class="flex items-center gap-2 w-full sm:w-auto">
                <button onclick="window.print()" class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-1.5 bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 px-4 py-2 rounded-md text-xs font-bold transition-colors">
                    <i class="fa-solid fa-print"></i> Cetak Browser
                </button>
                <a href="{{ route('admin.reports.attendance', ['event_id' => $selectedEvent->id, 'export' => 'pdf']) }}"
                   class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-1.5 bg-yogya-red hover:bg-yogya-reddark text-white px-4 py-2 rounded-md text-xs font-bold transition-colors">
                    <i class="fa-solid fa-file-pdf"></i> Unduh PDF Resmi (A4)
                </a>
            </div>
        @endif
    </div>

    @if(!$selectedEvent)
        <div class="bg-white rounded-lg border border-gray-200 p-12 text-center text-gray-400">
            Pilih salah satu event untuk melihat rekap kehadiran.
        </div>
    @else
        <!-- Summary Stat Cards -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="bg-white p-4 rounded-lg border border-gray-200 shadow-sm text-center">
                <div class="text-[10px] font-bold text-gray-400">Total Pendaftar</div>
                <div class="text-2xl font-bold text-gray-900 mt-1">{{ $stats['total_registered'] }}</div>
                <div class="text-[10px] text-gray-500">Kuota: {{ $selectedEvent->quota }}</div>
            </div>
            <div class="bg-white p-4 rounded-lg border border-gray-200 shadow-sm text-center">
                <div class="text-[10px] font-bold text-gray-400">Hadir (Checked-In)</div>
                <div class="text-2xl font-bold text-yogya-green mt-1">{{ $stats['total_checked_in'] }}</div>
                <div class="text-[10px] text-yogya-green font-semibold">{{ $stats['attendance_rate'] }}% Tingkat Hadir</div>
            </div>
            <div class="bg-white p-4 rounded-lg border border-gray-200 shadow-sm text-center">
                <div class="text-[10px] font-bold text-gray-400">Belum Hadir</div>
                <div class="text-2xl font-bold text-gray-500 mt-1">{{ $stats['total_registered'] - $stats['total_checked_in'] }}</div>
                <div class="text-[10px] text-gray-400">Peserta absen</div>
            </div>
            <div class="bg-white p-4 rounded-lg border border-gray-200 shadow-sm text-center">
                <div class="text-[10px] font-bold text-gray-400">Menunggu Bayar</div>
                <div class="text-2xl font-bold text-orange-600 mt-1">{{ $stats['total_unpaid'] }}</div>
                <div class="text-[10px] text-orange-700">Pending transfer</div>
            </div>
        </div>

        <!-- Printable Document Container (Official Letterhead) -->
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-8 sm:p-10 space-y-6">

            <!-- Official Letterhead Header -->
            <div class="border-b-2 border-gray-900 pb-5 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <img src="{{ asset('logo.png') }}" alt="Yogya Grand Karawang" class="h-12 w-auto">
                    <div>
                        <h2 class="font-bold text-lg text-gray-900 leading-tight">YOGYA GRAND KARAWANG</h2>
                        <p class="text-xs text-gray-600">Jl. Kertabumi No. 43, Karawang Kulon, Karawang Barat, Jawa Barat 41311</p>
                        <p class="text-[11px] text-gray-500">Telp / CS Event: 0812-9876-5432 • Web: event.yogyakarawang.test</p>
                    </div>
                </div>
                <div class="text-right hidden sm:block">
                    <span class="bg-gray-100 border border-gray-300 text-gray-800 text-[10px] font-mono px-2 py-1 rounded">
                        FORM-DOC-YKR-{{ date('Y') }}
                    </span>
                    <div class="text-[10px] text-gray-400 mt-1">Dicetak: {{ now()->translatedFormat('d F Y, H:i') }} WIB</div>
                </div>
            </div>

            <!-- Title -->
            <div class="text-center py-2">
                <h3 class="text-base sm:text-lg font-bold text-gray-900">
                    BERITA ACARA & DAFTAR HADIR PESERTA KEGIATAN
                </h3>
                <p class="text-xs text-yogya-red font-bold mt-0.5">{{ $selectedEvent->title }}</p>
            </div>

            <!-- Event Metadata Box -->
            <div class="bg-gray-50 border border-gray-200 rounded-md p-4 text-xs grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <span class="text-gray-500">Hari & Tanggal:</span>
                    <span class="font-bold text-gray-900 ml-1">{{ $selectedEvent->formatted_date }}</span>
                </div>
                <div>
                    <span class="text-gray-500">Waktu:</span>
                    <span class="font-bold text-gray-900 ml-1">{{ $selectedEvent->start_time }} - {{ $selectedEvent->end_time }}</span>
                </div>
                <div>
                    <span class="text-gray-500">Lokasi:</span>
                    <span class="font-bold text-gray-900 ml-1">{{ $selectedEvent->location }}</span>
                </div>
                <div>
                    <span class="text-gray-500">Status Biaya:</span>
                    <span class="font-bold text-gray-900 ml-1">{{ $selectedEvent->formatted_price }}</span>
                </div>
            </div>

            <!-- Table of Attendees -->
            <div class="border border-gray-200 rounded-md overflow-hidden">
                <table class="w-full text-left text-xs">
                    <thead class="bg-gray-100 text-gray-700 font-bold text-[10px] border-b border-gray-200">
                        <tr>
                            <th class="p-3 w-10 text-center">No</th>
                            <th class="p-3">Kode Tiket</th>
                            <th class="p-3">Nama Lengkap</th>
                            <th class="p-3">WhatsApp / HP</th>
                            <th class="p-3">Waktu Presensi</th>
                            <th class="p-3 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($registrations as $i => $r)
                            <tr class="{{ $r->is_checked_in ? 'bg-green-50' : '' }}">
                                <td class="p-3 text-center font-bold text-gray-500">{{ $i + 1 }}</td>
                                <td class="p-3 font-mono font-bold text-gray-900">{{ $r->reg_code }}</td>
                                <td class="p-3 font-bold text-gray-900">{{ $r->participant->name }}</td>
                                <td class="p-3 text-gray-600">{{ $r->participant->phone }}</td>
                                <td class="p-3 text-gray-600">
                                    {{ $r->is_checked_in ? optional($r->checked_in_at)->format('H:i:s') . ' WIB' : '-' }}
                                </td>
                                <td class="p-3 text-center">
                                    @if($r->is_checked_in)
                                        <span class="bg-yogya-green text-white text-[10px] font-bold px-2 py-0.5 rounded">HADIR</span>
                                    @else
                                        <span class="bg-gray-200 text-gray-600 text-[10px] font-bold px-2 py-0.5 rounded">BELUM</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-6 text-center text-gray-400">Belum ada peserta terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Signature Section -->
            <div class="pt-8 border-t border-gray-200 grid grid-cols-2 gap-8 text-xs text-center">
                <div>
                    <div class="text-gray-500">Petugas Meja Registrasi / Panitia:</div>
                    <div class="h-20 flex items-end justify-center font-bold text-gray-900 underline">
                        ( .................................................. )
                    </div>
                    <div class="text-gray-400 text-[10px]">Customer Relations Officer</div>
                </div>
                <div>
                    <div class="text-gray-500">Mengetahui & Menyetujui:</div>
                    <div class="h-20 flex items-end justify-center font-bold text-gray-900 underline">
                        ( .................................................. )
                    </div>
                    <div class="text-gray-400 text-[10px]">Store Manager Yogya Grand Karawang</div>
                </div>
            </div>

        </div>
    @endif

</div>
@endsection

