@extends('layouts.admin')

@section('title', 'Dashboard Admin - Event Yogya Grand Karawang')
@section('page_title', 'Ringkasan Dashboard Event')

@section('content')
<div class="space-y-6">

    <!-- Kartu Ringkasan -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

        <!-- Card 1: Total Event -->
        <div class="bg-white rounded-lg p-5 border border-gray-200 flex items-center justify-between">
            <div>
                <div class="text-xs font-semibold text-gray-500">Total Event</div>
                <div class="text-2xl font-bold text-gray-900 mt-1">{{ $totalEvents }}</div>
                <div class="text-[11px] text-yogya-green font-semibold mt-0.5">{{ $upcomingEvents }} Event Aktif</div>
            </div>
            <div class="w-11 h-11 rounded-md bg-red-50 text-yogya-red flex items-center justify-center text-lg">
                <i class="fa-solid fa-calendar-days"></i>
            </div>
        </div>

        <!-- Card 2: Total Pendaftar -->
        <div class="bg-white rounded-lg p-5 border border-gray-200 flex items-center justify-between">
            <div>
                <div class="text-xs font-semibold text-gray-500">Total Pendaftar</div>
                <div class="text-2xl font-bold text-gray-900 mt-1">{{ $totalRegistrations }}</div>
                <div class="text-[11px] text-gray-500 font-medium mt-0.5">Seluruh kegiatan</div>
            </div>
            <div class="w-11 h-11 rounded-md bg-gray-100 text-gray-700 flex items-center justify-center text-lg">
                <i class="fa-solid fa-users"></i>
            </div>
        </div>

        <!-- Card 3: Check-in / Presensi -->
        <div class="bg-white rounded-lg p-5 border border-gray-200 flex items-center justify-between">
            <div>
                <div class="text-xs font-semibold text-gray-500">Hadir / Check-in</div>
                <div class="text-2xl font-bold text-yogya-green mt-1">{{ $totalCheckedIn }}</div>
                <div class="text-[11px] text-gray-500 font-medium mt-0.5">{{ $attendanceRate }}% Kehadiran</div>
            </div>
            <div class="w-11 h-11 rounded-md bg-green-50 text-yogya-green flex items-center justify-center text-lg">
                <i class="fa-solid fa-user-check"></i>
            </div>
        </div>

        <!-- Card 4: Pending Payments -->
        <div class="bg-white rounded-lg p-5 border border-gray-200 flex items-center justify-between">
            <div>
                <div class="text-xs font-semibold text-gray-500">Verifikasi Bayar</div>
                <div class="text-2xl font-bold {{ $pendingPayments > 0 ? 'text-yogya-red' : 'text-gray-900' }} mt-1">
                    {{ $pendingPayments }}
                </div>
                <div class="text-[11px] text-gray-500 font-medium mt-0.5">Bukti transfer pending</div>
            </div>
            <div class="w-11 h-11 rounded-md bg-orange-50 text-orange-700 flex items-center justify-center text-lg">
                <i class="fa-solid fa-receipt"></i>
            </div>
        </div>

    </div>

    <!-- Pintasan Operasional -->
    <div class="bg-white rounded-lg p-4 sm:p-5 border border-gray-200 flex flex-col md:flex-row items-center justify-between gap-4">
        <div>
            <h3 class="font-semibold text-gray-900 text-sm flex items-center gap-2">
                <i class="fa-solid fa-bolt text-yogya-red"></i>
                <span>Pintasan Meja Registrasi (Entrance)</span>
            </h3>
            <p class="text-xs text-gray-500 mt-0.5">Buka pemindai QR atau cetak berita acara kehadiran untuk panitia.</p>
        </div>
        <div class="flex items-center gap-3 w-full md:w-auto">
            <a href="{{ route('admin.scan') }}" class="flex-1 md:flex-initial inline-flex items-center justify-center gap-2 bg-yogya-green hover:bg-yogya-greendark text-white px-4 py-2 rounded-md font-semibold text-xs transition-colors">
                <i class="fa-solid fa-qrcode"></i> Buka Scanner Kamera
            </a>
            <a href="{{ route('admin.reports.attendance') }}" class="flex-1 md:flex-initial inline-flex items-center justify-center gap-2 bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 px-4 py-2 rounded-md font-semibold text-xs transition-colors">
                <i class="fa-solid fa-print"></i> Berita Acara A4
            </a>
        </div>
    </div>

    <!-- BAGIAN: GRAFIK PERKEMBANGAN EVENT BULANAN YOGYA KARAWANG -->
    <div class="space-y-4">

        <!-- Header Filter & Ringkasan Bulanan -->
        <div class="bg-white rounded-lg p-4 sm:p-5 border border-gray-200 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-1.5 bg-red-50 text-yogya-red border border-red-200 text-[11px] font-semibold px-2 py-0.5 rounded-md mb-1.5">
                    <i class="fa-solid fa-chart-line"></i> Analisis Perkembangan
                </div>
                <h2 class="text-base sm:text-lg font-bold text-gray-900 leading-tight">
                    Perkembangan Event Tiap Bulan di Yogya Karawang
                </h2>
                <p class="text-xs text-gray-500 mt-0.5">
                    Tren pelaksanaan kegiatan, pendaftaran peserta, dan kehadiran bulanan.
                </p>
            </div>

            <!-- Filter Tahun -->
            <div class="flex items-center gap-2 w-full md:w-auto">
                <label class="text-xs font-semibold text-gray-600 whitespace-nowrap">Pilih Tahun:</label>
                <div class="relative w-full md:w-36">
                    <select onchange="window.location.href='?year=' + this.value"
                            class="w-full bg-white border border-gray-300 text-gray-900 text-xs font-semibold rounded-md px-3 py-2 focus:outline-none focus:border-yogya-red">
                        @foreach($availableYears as $yr)
                            <option value="{{ $yr }}" {{ $selectedYear == $yr ? 'selected' : '' }}>
                                Tahun {{ $yr }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- 4 Kartu Insight untuk Tahun Terpilih -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
            <div class="bg-white rounded-lg p-4 border border-gray-200">
                <div class="text-[11px] font-semibold text-gray-500">Event Tahun {{ $selectedYear }}</div>
                <div class="text-xl font-bold text-gray-900 mt-1">{{ $yearEventsTotal }} <span class="text-xs font-normal text-gray-500">Kegiatan</span></div>
                <div class="text-[11px] text-gray-500 mt-0.5">Diagendakan di tahun ini</div>
            </div>
            <div class="bg-white rounded-lg p-4 border border-gray-200">
                <div class="text-[11px] font-semibold text-gray-500">Pendaftar Tahun Ini</div>
                <div class="text-xl font-bold text-yogya-red mt-1">{{ $yearRegsTotal }} <span class="text-xs font-normal text-gray-500">Peserta</span></div>
                <div class="text-[11px] text-gray-500 mt-0.5">Total peminat event</div>
            </div>
            <div class="bg-white rounded-lg p-4 border border-gray-200">
                <div class="text-[11px] font-semibold text-gray-500">Rata-rata per Event</div>
                <div class="text-xl font-bold text-yogya-green mt-1">{{ $avgParticipantsPerEvent }} <span class="text-xs font-normal text-gray-500">Orang</span></div>
                <div class="text-[11px] text-gray-500 mt-0.5">Rasio antusiasme peserta</div>
            </div>
            <div class="bg-white rounded-lg p-4 border border-gray-200">
                <div class="text-[11px] font-semibold text-gray-500">Bulan Paling Ramai</div>
                <div class="text-sm font-bold text-orange-700 mt-1.5 truncate">{{ $peakMonthName }}</div>
                <div class="text-[11px] text-gray-500 mt-0.5">Puncak pendaftaran event</div>
            </div>
        </div>

        <!-- Grafik (Tren Bulanan + Distribusi Kategori) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

            <!-- Grafik 1: Tren Bulanan (Kolom 8) -->
            <div class="lg:col-span-8 bg-white rounded-lg border border-gray-200 p-5 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-gray-200">
                    <div>
                        <h3 class="font-bold text-gray-900 text-sm flex items-center gap-2">
                            <i class="fa-solid fa-chart-column text-yogya-red"></i>
                            <span>Tren Perkembangan Bulanan (Jan - Des {{ $selectedYear }})</span>
                        </h3>
                        <p class="text-xs text-gray-500 mt-0.5">Perbandingan jumlah event, pendaftaran peserta, dan kehadiran per bulan.</p>
                    </div>
                    <div class="flex items-center gap-2 text-[11px] font-semibold">
                        <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-md bg-red-50 text-yogya-red border border-red-200">
                            <span class="w-2 h-2 rounded-full bg-yogya-red"></span> Pendaftar
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-md bg-green-50 text-yogya-green border border-green-200">
                            <span class="w-2 h-2 rounded-full bg-yogya-green"></span> Hadir
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-md bg-orange-50 text-orange-800 border border-orange-200">
                            <span class="w-2 h-2 rounded-full bg-yogya-orange"></span> Event
                        </span>
                    </div>
                </div>

                <!-- Area Canvas -->
                <div class="relative w-full h-[320px] sm:h-[360px]">
                    <canvas id="monthlyEventChart"></canvas>
                </div>
            </div>

            <!-- Grafik 2: Distribusi Kategori Doughnut (Kolom 4) -->
            <div class="lg:col-span-4 bg-white rounded-lg border border-gray-200 p-5 space-y-4">
                <div class="pb-3 border-b border-gray-200">
                    <h3 class="font-bold text-gray-900 text-sm flex items-center gap-2">
                        <i class="fa-solid fa-chart-pie text-yogya-green"></i>
                        <span>Kategori Event Yogya</span>
                    </h3>
                    <p class="text-xs text-gray-500 mt-0.5">Proporsi jenis kegiatan yang diselenggarakan.</p>
                </div>

                <!-- Doughnut Canvas -->
                <div class="relative w-full h-[230px] flex items-center justify-center">
                    <canvas id="categoryDoughnutChart"></canvas>
                </div>

                <!-- Ringkasan Kategori -->
                <div class="space-y-2 pt-2 border-t border-gray-200 text-xs">
                    @foreach($categoryLabels as $idx => $catName)
                        <div class="flex items-center justify-between p-2 rounded-md bg-gray-50 border border-gray-200">
                            <span class="font-semibold text-gray-700 flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full" style="background-color: {{ ['#D81A22', '#009640', '#F7941D', '#FFDE00', '#6B7280', '#374151'][$idx % 6] }};"></span>
                                <span>{{ $catName }}</span>
                            </span>
                            <span class="font-bold text-gray-900">{{ $categoryValues[$idx] }} <span class="text-[10px] text-gray-500 font-normal">Event</span></span>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>

    </div>

</div>
@endsection

@push('scripts')
<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // --- 1. Grafik Gabungan Bulanan (Bar & Line) ---
        const monthlyCtx = document.getElementById('monthlyEventChart').getContext('2d');

        const chartLabels = @json($chartLabels);
        const eventData = @json($chartEventsData);
        const regData = @json($chartRegsData);
        const checkinData = @json($chartCheckedInData);

        new Chart(monthlyCtx, {
            type: 'bar',
            data: {
                labels: chartLabels,
                datasets: [
                    {
                        type: 'line',
                        label: 'Jumlah Event (Kegiatan)',
                        data: eventData,
                        borderColor: '#F7941D',
                        backgroundColor: '#F7941D',
                        borderWidth: 3,
                        pointBackgroundColor: '#FFFFFF',
                        pointBorderColor: '#F7941D',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        tension: 0.3,
                        yAxisID: 'yEvent',
                        order: 1
                    },
                    {
                        type: 'bar',
                        label: 'Peserta Terdaftar (Orang)',
                        data: regData,
                        backgroundColor: '#D81A22',
                        hoverBackgroundColor: '#b31219',
                        borderRadius: 6,
                        borderSkipped: false,
                        barPercentage: 0.6,
                        categoryPercentage: 0.8,
                        yAxisID: 'yParticipant',
                        order: 2
                    },
                    {
                        type: 'bar',
                        label: 'Peserta Hadir (Check-in)',
                        data: checkinData,
                        backgroundColor: '#009640',
                        hoverBackgroundColor: '#007a34',
                        borderRadius: 6,
                        borderSkipped: false,
                        barPercentage: 0.6,
                        categoryPercentage: 0.8,
                        yAxisID: 'yParticipant',
                        order: 3
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                plugins: {
                    legend: {
                        display: false // Legenda sudah dibuat manual di atas grafik
                    },
                    tooltip: {
                        backgroundColor: '#111827',
                        titleColor: '#FFFFFF',
                        bodyColor: '#E5E7EB',
                        padding: 10,
                        cornerRadius: 6,
                        titleFont: { weight: 'bold', size: 13 },
                        bodyFont: { size: 12 },
                        boxPadding: 6,
                        callbacks: {
                            label: function(context) {
                                if (context.dataset.yAxisID === 'yEvent') {
                                    return ` ${context.dataset.label}: ${context.raw} Kegiatan`;
                                }
                                return ` ${context.dataset.label}: ${context.raw} Peserta`;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: { weight: 'bold', size: 11 },
                            color: '#4B5563'
                        }
                    },
                    yParticipant: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            font: { size: 11 },
                            color: '#6B7280'
                        },
                        grid: {
                            color: '#F3F4F6'
                        },
                        title: {
                            display: true,
                            text: 'Peserta (Orang)',
                            font: { size: 10, weight: 'bold' },
                            color: '#6B7280'
                        }
                    },
                    yEvent: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        beginAtZero: true,
                        suggestedMax: 5,
                        grid: {
                            drawOnChartArea: false
                        },
                        ticks: {
                            precision: 0,
                            font: { size: 11 },
                            color: '#DB7F0E'
                        },
                        title: {
                            display: true,
                            text: 'Kegiatan (Event)',
                            font: { size: 10, weight: 'bold' },
                            color: '#DB7F0E'
                        }
                    }
                }
            }
        });

        // --- 2. Grafik Doughnut Distribusi Kategori ---
        const catCtx = document.getElementById('categoryDoughnutChart').getContext('2d');
        const catLabels = @json($categoryLabels);
        const catValues = @json($categoryValues);
        const catColors = ['#D81A22', '#009640', '#F7941D', '#FFDE00', '#6B7280', '#374151'];

        new Chart(catCtx, {
            type: 'doughnut',
            data: {
                labels: catLabels,
                datasets: [{
                    data: catValues,
                    backgroundColor: catColors.slice(0, catLabels.length),
                    borderWidth: 2,
                    borderColor: '#FFFFFF',
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#111827',
                        padding: 10,
                        cornerRadius: 6,
                        callbacks: {
                            label: function(context) {
                                return ` ${context.label}: ${context.raw} Event`;
                            }
                        }
                    }
                }
            }
        });
    });
</script>
@endpush
