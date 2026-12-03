<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - Event Yogya Grand Karawang')</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        yogya: {
                            red: '#D81A22',
                            reddark: '#b31219',
                            green: '#009640',
                            greendark: '#007a34',
                            yellow: '#FFDE00',
                            yellowdark: '#E6C600',
                            orange: '#F7941D',
                            orangedark: '#DB7F0E',
                        }
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background-color: #F3F4F6;
        }

        /* Hamburger: garis berubah jadi X */
        .hamburger-toggle.is-active .line-1 {
            transform: translateY(8px) rotate(45deg);
            width: 1.5rem !important;
        }
        .hamburger-toggle.is-active .line-2 {
            opacity: 0;
            transform: translateX(8px);
        }
        .hamburger-toggle.is-active .line-3 {
            transform: translateY(-8px) rotate(-45deg);
            width: 1.5rem !important;
        }

        /* Smooth Desktop Sidebar Collapse to Compact Icon/Logo Mode */
        #sidebar {
            transition: width 0.25s cubic-bezier(0.4, 0, 0.2, 1), transform 0.2s ease-in-out;
        }
        @media (min-width: 768px) {
            #sidebar {
                width: 15rem; /* w-60 (240px) */
            }
            html.sidebar-collapsed #sidebar,
            body.sidebar-collapsed #sidebar {
                width: 4.75rem !important; /* 76px compact icon sidebar */
            }
            html.sidebar-collapsed #sidebar .sidebar-text,
            body.sidebar-collapsed #sidebar .sidebar-text,
            html.sidebar-collapsed #sidebar .sidebar-heading,
            body.sidebar-collapsed #sidebar .sidebar-heading,
            html.sidebar-collapsed #sidebar .sidebar-badge,
            body.sidebar-collapsed #sidebar .sidebar-badge,
            html.sidebar-collapsed #sidebar .sidebar-wadah-section,
            body.sidebar-collapsed #sidebar .sidebar-wadah-section,
            html.sidebar-collapsed #sidebar .sidebar-footer-expanded,
            body.sidebar-collapsed #sidebar .sidebar-footer-expanded,
            html.sidebar-collapsed #sidebar .sidebar-brand-expanded,
            body.sidebar-collapsed #sidebar .sidebar-brand-expanded {
                display: none !important;
            }
            html.sidebar-collapsed #sidebar .sidebar-brand-collapsed,
            body.sidebar-collapsed #sidebar .sidebar-brand-collapsed,
            html.sidebar-collapsed #sidebar .sidebar-footer-collapsed,
            body.sidebar-collapsed #sidebar .sidebar-footer-collapsed {
                display: flex !important;
            }
            html.sidebar-collapsed #sidebar .sidebar-header,
            body.sidebar-collapsed #sidebar .sidebar-header {
                flex-direction: column !important;
                gap: 0.625rem !important;
                padding: 0.75rem 0.5rem !important;
                align-items: center !important;
                justify-content: center !important;
            }
            html.sidebar-collapsed #sidebar .sidebar-nav-link,
            body.sidebar-collapsed #sidebar .sidebar-nav-link {
                justify-content: center !important;
                padding-left: 0.5rem !important;
                padding-right: 0.5rem !important;
            }
            html.sidebar-collapsed #sidebar .sidebar-nav-link i,
            body.sidebar-collapsed #sidebar .sidebar-nav-link i {
                margin: 0 !important;
                font-size: 1.15rem;
            }
        }
    </style>
    <script>
        try {
            if (localStorage.getItem('admin_sidebar_collapsed') === '1' && window.innerWidth >= 768) {
                document.documentElement.classList.add('sidebar-collapsed');
            }
        } catch (_) {}
    </script>
    @stack('styles')
</head>
<body class="min-h-screen bg-gray-100 flex flex-col md:flex-row">

    <!-- Mobile Topbar with Hamburger -->
    <div id="mobile-topbar" class="md:hidden bg-white border-b border-gray-200 px-4 py-2.5 flex items-center justify-between sticky top-0 z-20">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
            <img src="{{ asset('logo.png') }}" alt="Logo" class="h-6 w-auto object-contain">
            <div class="h-4 w-px bg-gray-200"></div>
            <img src="{{ asset('event-badge.png') }}" alt="Event" class="h-5 w-auto object-contain">
        </a>
        <button id="mobile-sidebar-toggle-btn" onclick="toggleMobileSidebar()" class="hamburger-toggle group flex flex-col justify-center items-end w-9 h-9 p-1.5 rounded-md text-gray-700 hover:bg-gray-100 focus:outline-none transition-colors" aria-label="Toggle menu navigasi">
            <span class="line-1 block h-0.5 w-5 bg-current rounded-full transition-all duration-300 origin-center"></span>
            <span class="line-2 block h-0.5 w-3 bg-current rounded-full my-1 transition-all duration-300 origin-center group-hover:w-5"></span>
            <span class="line-3 block h-0.5 w-4 bg-current rounded-full transition-all duration-300 origin-center"></span>
        </button>
    </div>

    <!-- Mobile Drawer Backdrop Overlay -->
    <div id="sidebar-backdrop" onclick="closeMobileSidebar()" class="hidden fixed inset-0 bg-black/50 z-40 md:hidden"></div>

    <!-- Left Sidebar (Desktop Stationary Sticky / Mobile Drawer) -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-72 max-w-[85vw] bg-white text-gray-700 h-full flex flex-col overflow-hidden border-r border-gray-200 transform -translate-x-full transition-all duration-200 ease-in-out md:translate-x-0 md:self-start md:sticky md:top-0 md:h-screen md:flex-shrink-0 md:z-30">
        <!-- Sidebar Brand Header -->
        <div class="sidebar-header p-4 border-b border-gray-200 flex items-center justify-between">
            <!-- Full Brand (Expanded) -->
            <a href="{{ route('admin.dashboard') }}" class="sidebar-brand-expanded flex items-center gap-2">
                <img src="{{ asset('logo.png') }}" alt="YOGYA Grand Karawang" class="h-6 w-auto object-contain">
                <div class="h-5 w-px bg-gray-200"></div>
                <img src="{{ asset('event-badge.png') }}" alt="Event" class="h-5 w-auto object-contain">
            </a>
            <!-- Mini Brand (Collapsed Mode / Logo & Icon) -->
            <a href="{{ route('admin.dashboard') }}" class="sidebar-brand-collapsed hidden flex-col items-center justify-center" title="Panel Admin Yogya">
                <img src="{{ asset('logo.png') }}" alt="Logo" class="h-5 w-auto object-contain mb-1">
                <img src="{{ asset('event-badge.png') }}" alt="Event" class="h-3.5 w-auto object-contain">
            </a>
            <!-- Button Collapse Sidebar (Asymmetric Hamburger in Sidebar) -->
            <button onclick="toggleAdminSidebar()" type="button" id="sidebar-collapse-toggle-btn"
                    class="group flex flex-col justify-center items-center w-8 h-8 p-1.5 rounded-md text-gray-500 hover:text-yogya-red hover:bg-gray-100 transition-colors focus:outline-none shrink-0"
                    title="Sembunyikan / Tampilkan Menu" aria-label="Toggle Sidebar">
                <span class="block h-0.5 w-5 bg-current rounded-full transition-all duration-200"></span>
                <span class="block h-0.5 w-3 bg-current rounded-full my-1 transition-all duration-200 group-hover:w-5"></span>
                <span class="block h-0.5 w-4 bg-current rounded-full transition-all duration-200"></span>
            </button>
        </div>

        <!-- Sidebar Navigation Menu -->
        <nav class="flex-1 px-2 py-3 space-y-0.5 text-sm overflow-y-auto">
            <div class="sidebar-heading px-3 pt-1 pb-2 text-xs font-semibold text-gray-500">Menu Utama</div>

            <!-- Dashboard -->
            <a href="{{ route('admin.dashboard') }}" title="Dashboard Ringkasan" class="sidebar-nav-link flex items-center gap-2.5 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-red-50 text-yogya-red font-semibold' : 'text-gray-700 hover:bg-gray-100 font-medium' }}">
                <i class="fa-solid fa-chart-pie w-5 text-center shrink-0"></i>
                <span class="sidebar-text truncate">Dashboard Ringkasan</span>
            </a>

            <!-- Kelola Event -->
            <a href="{{ route('admin.events.index') }}" title="Manajemen Event" class="sidebar-nav-link flex items-center gap-2.5 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('admin.events.*') && !request()->routeIs('admin.events.archived') && !request()->has('event_id') ? 'bg-red-50 text-yogya-red font-semibold' : 'text-gray-700 hover:bg-gray-100 font-medium' }}">
                <i class="fa-solid fa-calendar-days w-5 text-center shrink-0"></i>
                <span class="sidebar-text truncate">Manajemen Event</span>
            </a>

            <!-- Arsip Acara -->
            <a href="{{ route('admin.events.archived') }}" title="Arsip Acara" class="sidebar-nav-link flex items-center gap-2.5 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('admin.events.archived') ? 'bg-red-50 text-yogya-red font-semibold' : 'text-gray-700 hover:bg-gray-100 font-medium' }}">
                <i class="fa-solid fa-box-archive w-5 text-center shrink-0"></i>
                <span class="sidebar-text truncate">Arsip Acara</span>
            </a>

            <!-- Wadah Peserta & Presensi -->
            <a href="{{ route('admin.registrations.index') }}" title="Wadah Peserta Event" class="sidebar-nav-link flex items-center gap-2.5 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('admin.registrations.*') ? 'bg-red-50 text-yogya-red font-semibold' : 'text-gray-700 hover:bg-gray-100 font-medium' }}">
                <i class="fa-solid fa-folder-open w-5 text-center shrink-0"></i>
                <span class="sidebar-text truncate">Wadah Peserta Event</span>
            </a>

            <!-- Scanner -->
            <a href="{{ route('admin.scan') }}" title="Scanner Tiket Masuk" class="sidebar-nav-link flex items-center gap-2.5 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('admin.scan') ? 'bg-green-50 text-yogya-green font-semibold' : 'text-gray-700 hover:bg-gray-100 font-medium' }}">
                <i class="fa-solid fa-qrcode w-5 text-center shrink-0"></i>
                <span class="sidebar-text truncate">Scanner Tiket Masuk</span>
            </a>

            <!-- Rekap & Berita Acara -->
            <a href="{{ route('admin.reports.attendance') }}" title="Rekap & Berita Acara" class="sidebar-nav-link flex items-center gap-2.5 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('admin.reports.*') ? 'bg-red-50 text-yogya-red font-semibold' : 'text-gray-700 hover:bg-gray-100 font-medium' }}">
                <i class="fa-solid fa-file-invoice w-5 text-center shrink-0"></i>
                <span class="sidebar-text truncate">Rekap & Berita Acara</span>
            </a>

            <!-- Cetak Sertifikat Peserta -->
            <a href="{{ route('admin.certificates.print_hub') }}" title="Cetak Sertifikat" class="sidebar-nav-link flex items-center gap-2.5 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('admin.certificates.print_hub') ? 'bg-red-50 text-yogya-red font-semibold' : 'text-gray-700 hover:bg-gray-100 font-medium' }}">
                <i class="fa-solid fa-award w-5 text-center shrink-0"></i>
                <span class="sidebar-text truncate">Cetak Sertifikat</span>
            </a>

            <!-- Sertifikat Juara (Khusus Pemenang Lomba) -->
            <a href="{{ route('admin.certificates.winner_hub') }}" title="Sertifikat Juara" class="sidebar-nav-link flex items-center gap-2.5 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('admin.certificates.winner_hub') ? 'bg-amber-50 text-amber-700 font-semibold' : 'text-gray-700 hover:bg-gray-100 font-medium' }}">
                <i class="fa-solid fa-trophy w-5 text-center shrink-0 text-amber-600"></i>
                <span class="sidebar-text truncate">Sertifikat Juara</span>
            </a>

            <!-- Kerjasama Event -->
            <a href="{{ route('admin.partnerships.index') }}" title="Kerjasama Event" class="sidebar-nav-link flex items-center justify-between px-3 py-2 rounded-md transition-colors {{ request()->routeIs('admin.partnerships.*') ? 'bg-red-50 text-yogya-red font-semibold' : 'text-gray-700 hover:bg-gray-100 font-medium' }}">
                <div class="flex items-center gap-2.5">
                    <i class="fa-solid fa-handshake w-5 text-center shrink-0"></i>
                    <span class="sidebar-text truncate">Kerjasama Event</span>
                </div>
                @php
                    $pendingCount = \App\Models\EventPartnership::where('status', 'PENDING')->count();
                @endphp
                @if($pendingCount > 0)
                    <span class="sidebar-badge text-xs bg-orange-100 text-orange-800 px-1.5 py-0.5 rounded-md font-semibold">{{ $pendingCount }}</span>
                @endif
            </a>

            <!-- Pilih Wadah Cepat -->
            @if(!empty($sidebarEvents) && count($sidebarEvents) > 0)
                <div class="sidebar-wadah-section pt-4">
                    <div class="sidebar-heading px-3 pb-2 text-xs font-semibold text-gray-500 flex items-center justify-between">
                        <span>Pilih Wadah Cepat</span>
                        <span class="sidebar-badge text-xs bg-gray-100 text-gray-600 px-1.5 py-0.5 rounded-md font-semibold">{{ count($sidebarEvents) }}</span>
                    </div>
                    <div class="space-y-0.5 max-h-48 overflow-y-auto">
                        @foreach($sidebarEvents as $sEvt)
                            <a href="{{ route('admin.registrations.index', ['event_id' => $sEvt->id]) }}"
                               class="sidebar-nav-link flex items-center justify-between px-3 py-2 rounded-md text-xs transition-colors {{ (request()->query('event_id') == $sEvt->id) ? 'bg-red-50 text-yogya-red font-semibold' : 'text-gray-600 hover:bg-gray-100 font-medium' }}"
                               title="{{ $sEvt->title }}">
                                <span class="truncate flex items-center gap-2">
                                    <i class="fa-solid fa-folder text-[10px] shrink-0"></i>
                                    <span class="truncate sidebar-text">{{ $sEvt->title }}</span>
                                </span>
                                <span class="sidebar-badge text-xs px-1.5 py-0.5 rounded-md font-semibold ml-1 flex-shrink-0 {{ $sEvt->registrations_count > 0 ? 'bg-gray-200 text-gray-800' : 'bg-gray-100 text-gray-400' }}">
                                    {{ $sEvt->registrations_count }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="sidebar-heading pt-4 px-3 pb-2 text-xs font-semibold text-gray-500">Pintasan Luar</div>

            <!-- Public Web -->
            <a href="{{ route('home') }}" target="_blank" title="Lihat Web Pengunjung" class="sidebar-nav-link flex items-center gap-2.5 px-3 py-2 rounded-md text-gray-700 hover:bg-gray-100 font-medium transition-colors">
                <i class="fa-solid fa-arrow-up-right-from-square w-5 text-center shrink-0"></i>
                <span class="sidebar-text truncate">Lihat Web Pengunjung</span>
            </a>
        </nav>

        <!-- Sidebar Footer / Logout -->
        <div class="p-3 border-t border-gray-200">
            <div class="sidebar-footer-expanded flex items-center justify-between px-1 pb-2 text-xs text-gray-500">
                <span class="flex items-center gap-1.5 truncate">
                    <i class="fa-solid fa-shield-halved text-yogya-green shrink-0"></i>
                    <span class="truncate">{{ session('admin_email', 'Admin') }}</span>
                </span>
                <span class="text-xs bg-gray-100 text-gray-600 px-1.5 py-0.5 rounded-md font-semibold shrink-0">Admin</span>
            </div>
            <form id="admin_logout_form" action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="button" onclick="confirmLogout()" class="sidebar-footer-expanded w-full flex items-center justify-center gap-2 bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 px-3 py-2 rounded-md text-sm font-semibold transition-colors" title="Keluar dari Panel Admin">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Keluar (Logout)</span>
                </button>
                <button type="button" onclick="confirmLogout()" class="sidebar-footer-collapsed hidden w-full items-center justify-center p-2 rounded-md text-gray-700 hover:text-yogya-red hover:bg-red-50 border border-gray-200 text-base transition-colors" title="Keluar (Logout)">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Topbar inside main area -->
        <header class="bg-white border-b border-gray-200 px-4 sm:px-6 py-3.5 flex items-center justify-between sticky top-0 z-30">
            <div class="flex items-center gap-3">
                <div>
                    <h1 class="text-base sm:text-lg font-bold text-gray-900 leading-tight">@yield('page_title', 'Dashboard')</h1>
                    <p class="text-[11px] text-gray-500 hidden sm:block">YOGYA Grand Karawang • Jl. Kertabumi No. 43 Karawang Kulon</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.events.create') }}" class="inline-flex items-center gap-1.5 bg-yogya-red hover:bg-yogya-reddark text-white px-3 py-2 rounded-md text-sm font-semibold transition-colors">
                    <i class="fa-solid fa-plus text-xs"></i>
                    <span class="hidden sm:inline">Tambah Event</span>
                </a>
                <a href="{{ route('admin.scan') }}" class="inline-flex items-center gap-1.5 bg-yogya-green hover:bg-yogya-greendark text-white px-3 py-2 rounded-md text-sm font-semibold transition-colors">
                    <i class="fa-solid fa-qrcode text-xs"></i>
                    <span class="hidden sm:inline">Scan Tiket</span>
                </a>
            </div>
        </header>

        <!-- Flash Alert Messages in Admin -->
        <div class="px-6 pt-4">
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 px-4 py-3 rounded-md mb-3 text-green-800 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-circle-check"></i>
                        <span class="font-medium text-sm">{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-gray-500 hover:text-gray-800"><i class="fa-solid fa-xmark"></i></button>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-50 border border-red-200 px-4 py-3 rounded-md mb-3 text-red-800 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span class="font-medium text-sm">{{ session('error') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-gray-500 hover:text-gray-800"><i class="fa-solid fa-xmark"></i></button>
                </div>
            @endif

            @if(session('info'))
                <div class="bg-yellow-50 border border-yellow-300 px-4 py-3 rounded-md mb-3 text-gray-800 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-circle-info"></i>
                        <span class="font-medium text-sm">{{ session('info') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-gray-500 hover:text-gray-800"><i class="fa-solid fa-xmark"></i></button>
                </div>
            @endif
        </div>

        <!-- Body Content -->
        <main class="flex-1 p-6">
            @yield('content')
        </main>
    </div>

    <!-- Global Confirmation / Validation Modal -->
    <div id="custom_confirm_modal" class="hidden fixed inset-0 z-[100] flex items-center justify-center p-4">
        <!-- Backdrop overlay -->
        <div id="confirm_modal_backdrop" onclick="closeConfirmModal(false)" class="fixed inset-0 bg-black/50"></div>

        <!-- Modal Dialog Box -->
        <div id="confirm_modal_card" class="relative bg-white rounded-lg max-w-sm w-full p-6 text-center border border-gray-200 z-10">
            <!-- Close button top-right -->
            <button type="button" onclick="closeConfirmModal(false)" class="absolute top-3 right-3 text-gray-500 hover:text-gray-800 w-8 h-8 rounded-md hover:bg-gray-100 flex items-center justify-center transition-colors">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>

            <!-- Icon (Dynamic by type) -->
            <div id="confirm_modal_icon_wrapper" class="w-12 h-12 rounded-md bg-red-50 text-yogya-red border border-red-200 flex items-center justify-center text-xl mx-auto mb-3">
                <i id="confirm_modal_icon" class="fa-solid fa-triangle-exclamation"></i>
            </div>

            <!-- Title -->
            <h3 id="confirm_modal_title" class="text-base font-bold text-gray-900">
                Konfirmasi Tindakan
            </h3>

            <!-- Description / Message -->
            <div id="confirm_modal_message" class="text-sm text-gray-600 mt-2">
                Apakah Anda yakin ingin melanjutkan tindakan ini?
            </div>

            <!-- Action Buttons -->
            <div class="grid grid-cols-2 gap-2 mt-6">
                <button type="button" id="confirm_modal_cancel_btn" onclick="closeConfirmModal(false)"
                        class="w-full bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 font-semibold py-2 px-3 rounded-md text-sm transition-colors">
                    Batal
                </button>
                <button type="button" id="confirm_modal_ok_btn" onclick="closeConfirmModal(true)"
                        class="w-full bg-yogya-red hover:bg-yogya-reddark text-white font-semibold py-2 px-3 rounded-md text-sm transition-colors flex items-center justify-center gap-1.5">
                    <span>Ya, Lanjutkan</span>
                </button>
            </div>
        </div>
    </div>

    <script>
        function openMobileSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            const btn = document.getElementById('mobile-sidebar-toggle-btn');
            if (sidebar) {
                sidebar.classList.remove('-translate-x-full');
                sidebar.classList.add('translate-x-0');
            }
            if (backdrop) {
                backdrop.classList.remove('hidden');
            }
            if (btn) {
                btn.classList.add('is-active');
            }
            document.body.classList.add('overflow-hidden', 'md:overflow-auto');
        }

        function closeMobileSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            const btn = document.getElementById('mobile-sidebar-toggle-btn');
            if (sidebar) {
                sidebar.classList.add('-translate-x-full');
                sidebar.classList.remove('translate-x-0');
            }
            if (backdrop) {
                backdrop.classList.add('hidden');
            }
            if (btn) {
                btn.classList.remove('is-active');
            }
            document.body.classList.remove('overflow-hidden', 'md:overflow-auto');
        }

        function toggleMobileSidebar() {
            const sidebar = document.getElementById('sidebar');
            if (sidebar && sidebar.classList.contains('translate-x-0')) {
                closeMobileSidebar();
            } else {
                openMobileSidebar();
            }
        }

        function toggleAdminSidebar() {
            if (window.innerWidth < 768) {
                toggleMobileSidebar();
            } else {
                const isCollapsed = document.documentElement.classList.toggle('sidebar-collapsed');
                document.body.classList.toggle('sidebar-collapsed', isCollapsed);
                try {
                    localStorage.setItem('admin_sidebar_collapsed', isCollapsed ? '1' : '0');
                } catch (_) {}
            }
        }

        // Pulihkan status sidebar dari localStorage pada layar desktop
        try {
            if (window.innerWidth >= 768 && localStorage.getItem('admin_sidebar_collapsed') === '1') {
                document.documentElement.classList.add('sidebar-collapsed');
                document.body.classList.add('sidebar-collapsed');
            }
        } catch (_) {}

        // --- Global Confirmation / Validation Modal Logic ---
        let confirmModalCallback = null;

        function showConfirmModal(options) {
            return new Promise((resolve) => {
                const modal = document.getElementById('custom_confirm_modal');
                const iconWrapper = document.getElementById('confirm_modal_icon_wrapper');
                const icon = document.getElementById('confirm_modal_icon');
                const titleEl = document.getElementById('confirm_modal_title');
                const messageEl = document.getElementById('confirm_modal_message');
                const okBtn = document.getElementById('confirm_modal_ok_btn');
                const cancelBtn = document.getElementById('confirm_modal_cancel_btn');

                if (!modal) {
                    resolve(true);
                    return;
                }

                const type = options.type || 'danger';
                titleEl.textContent = options.title || 'Konfirmasi Tindakan';
                messageEl.innerHTML = options.message || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
                okBtn.innerHTML = options.confirmText ? `<span>${options.confirmText}</span>` : '<span>Ya, Lanjutkan</span>';
                cancelBtn.textContent = options.cancelText || 'Batal';

                const okBase = 'w-full text-white font-semibold py-2 px-3 rounded-md text-sm transition-colors flex items-center justify-center gap-1.5';
                if (type === 'danger') {
                    iconWrapper.className = 'w-12 h-12 rounded-md bg-red-50 text-yogya-red border border-red-200 flex items-center justify-center text-xl mx-auto mb-3';
                    icon.className = options.icon || 'fa-solid fa-trash-can';
                    okBtn.className = okBase + ' bg-yogya-red hover:bg-yogya-reddark';
                } else if (type === 'warning') {
                    iconWrapper.className = 'w-12 h-12 rounded-md bg-orange-50 text-yogya-orange border border-orange-200 flex items-center justify-center text-xl mx-auto mb-3';
                    icon.className = options.icon || 'fa-solid fa-triangle-exclamation';
                    okBtn.className = okBase + ' bg-yogya-orange hover:bg-yogya-orangedark';
                } else if (type === 'logout') {
                    iconWrapper.className = 'w-12 h-12 rounded-md bg-red-50 text-yogya-red border border-red-200 flex items-center justify-center text-xl mx-auto mb-3';
                    icon.className = 'fa-solid fa-arrow-right-from-bracket';
                    okBtn.className = okBase + ' bg-yogya-red hover:bg-yogya-reddark';
                } else if (type === 'success') {
                    iconWrapper.className = 'w-12 h-12 rounded-md bg-green-50 text-yogya-green border border-green-200 flex items-center justify-center text-xl mx-auto mb-3';
                    icon.className = options.icon || 'fa-solid fa-circle-check';
                    okBtn.className = okBase + ' bg-yogya-green hover:bg-yogya-greendark';
                } else {
                    iconWrapper.className = 'w-12 h-12 rounded-md bg-yellow-50 text-gray-800 border border-yellow-300 flex items-center justify-center text-xl mx-auto mb-3';
                    icon.className = options.icon || 'fa-solid fa-circle-info';
                    okBtn.className = okBase + ' bg-gray-900 hover:bg-gray-800';
                }

                confirmModalCallback = (result) => {
                    if (result && typeof options.onConfirm === 'function') {
                        options.onConfirm();
                    } else if (!result && typeof options.onCancel === 'function') {
                        options.onCancel();
                    }
                    resolve(result);
                };

                modal.classList.remove('hidden');
            });
        }

        function closeConfirmModal(confirmed) {
            const modal = document.getElementById('custom_confirm_modal');
            if (modal) {
                modal.classList.add('hidden');
                if (confirmModalCallback) {
                    confirmModalCallback(confirmed);
                    confirmModalCallback = null;
                }
            }
        }

        function confirmLogout() {
            showConfirmModal({
                title: 'Keluar dari Panel Admin?',
                message: 'Sesi aktif Anda akan diakhiri. Anda perlu masuk kembali dengan akun Google admin.',
                type: 'logout',
                icon: 'fa-solid fa-arrow-right-from-bracket',
                confirmText: 'Ya, Keluar (Logout)',
                cancelText: 'Batal',
                onConfirm: () => {
                    document.getElementById('admin_logout_form').submit();
                }
            });
        }

        document.addEventListener('keydown', function(e) {
            const modal = document.getElementById('custom_confirm_modal');
            if (modal && !modal.classList.contains('hidden')) {
                if (e.key === 'Escape') {
                    closeConfirmModal(false);
                } else if (e.key === 'Enter') {
                    closeConfirmModal(true);
                }
            }
        });

        // Intercept any form with data-confirm automatically
        document.addEventListener('submit', function(e) {
            const form = e.target;
            if (form && form.hasAttribute && form.hasAttribute('data-confirm')) {
                e.preventDefault();
                const msg = form.getAttribute('data-confirm');
                const title = form.getAttribute('data-confirm-title') || 'Konfirmasi Tindakan';
                const type = form.getAttribute('data-confirm-type') || 'danger';
                const btnText = form.getAttribute('data-confirm-btn') || 'Ya, Lanjutkan';
                showConfirmModal({
                    title: title,
                    message: msg,
                    type: type,
                    confirmText: btnText,
                    onConfirm: () => {
                        form.removeAttribute('data-confirm');
                        form.submit();
                    }
                });
            }
        });
    </script>
    <script src="{{ asset('js/countdown.js') }}"></script>

    @stack('scripts')
</body>
</html>
