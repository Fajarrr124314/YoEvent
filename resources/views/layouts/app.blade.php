<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Event.YogyaGrandKarawang - Portal Event Resmi')</title>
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
                            gray: '#F8F9FA'
                        }
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background-color: #F8F9FA;
            color: #1F2937;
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
    </style>
    @stack('styles')
</head>
<body class="flex flex-col min-h-screen">

        <!-- Header Navigation -->
    <header class="bg-white border-b border-gray-200 sticky top-0 z-40">
        <!-- Strip warna Yogya -->
        <div class="flex h-1">
            <span class="flex-1 bg-yogya-red"></span>
            <span class="flex-1 bg-yogya-green"></span>
            <span class="flex-1 bg-yogya-yellow"></span>
            <span class="flex-1 bg-yogya-orange"></span>
        </div>

        <!-- Bar akun (tablet & desktop) -->
        <div class="hidden md:block bg-gray-50 border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-10 flex items-center justify-end gap-3 text-xs">
                @auth
                    @if(session('admin_authenticated'))
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 bg-yogya-red hover:bg-yogya-reddark text-white px-3 py-1.5 rounded-md font-semibold transition-colors">
                            <i class="fa-solid fa-gauge"></i> Panel Admin
                        </a>
                    @endif
                    <a href="{{ route('user.account') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md font-semibold text-gray-700 hover:bg-white transition-colors">
                        <i class="fa-solid fa-ticket text-yogya-red"></i> Tiket Saya
                    </a>
                    <span class="h-5 w-px bg-gray-300"></span>
                    <span class="inline-flex items-center gap-2 font-semibold text-gray-800">
                        <span class="w-6 h-6 rounded-md bg-yogya-yellow text-gray-900 flex items-center justify-center font-bold">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        <span class="max-w-[160px] truncate">{{ auth()->user()->name }}</span>
                    </span>
                    <form method="POST" action="{{ route('user.logout') }}">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-md border border-gray-300 bg-white hover:bg-gray-100 text-gray-700 font-semibold transition-colors">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('user.google.redirect') }}" class="inline-flex items-center gap-2 bg-white hover:bg-gray-100 border border-gray-300 text-gray-800 px-3 py-1.5 rounded-md font-semibold transition-colors">
                        <x-google-logo class="w-4 h-4" /> Masuk dengan Google
                    </a>
                @endauth
            </div>
        </div>

        <!-- Baris utama: logo + menu -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-6">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0">
                    <img src="{{ asset('logo.png') }}" alt="YOGYA Grand Karawang" class="h-9 sm:h-10 w-auto object-contain">
                    <div class="h-8 w-px bg-gray-300"></div>
                    <img src="{{ asset('event-badge.png') }}" alt="Event" class="h-8 sm:h-9 w-auto object-contain">
                </a>

                <!-- Menu desktop -->
                <nav class="hidden lg:flex items-center gap-1 text-sm font-semibold whitespace-nowrap">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('home') ? 'bg-red-50 text-yogya-red' : 'text-gray-700 hover:bg-gray-100' }}">
                        <i class="fa-solid fa-calendar-days"></i> Katalog Event
                    </a>
                    <a href="{{ route('partnerships.index') }}" class="inline-flex items-center gap-2 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('partnerships.*') ? 'bg-orange-50 text-yogya-orange' : 'text-gray-700 hover:bg-gray-100' }}">
                        <i class="fa-solid fa-handshake"></i> Kerjasama Event
                    </a>
                    <a href="{{ route('certificates.search') }}" class="inline-flex items-center gap-2 px-3 py-2 rounded-md transition-colors {{ request()->routeIs('certificates.*') ? 'bg-green-50 text-yogya-green' : 'text-gray-700 hover:bg-gray-100' }}">
                        <i class="fa-solid fa-award"></i> Cek & Verifikasi Sertifikat
                    </a>
                </nav>

                <!-- Tombol menu mobile -->
                <div class="flex lg:hidden items-center">
                    <button id="mobile-menu-btn" type="button" class="hamburger-toggle group flex flex-col justify-center items-end w-10 h-10 p-2 rounded-md text-gray-700 hover:bg-gray-100 focus:outline-none transition-colors" aria-label="Buka menu navigasi" aria-expanded="false">
                        <span class="line-1 block h-0.5 w-6 bg-current rounded-full transition-all duration-300 origin-center"></span>
                        <span class="line-2 block h-0.5 w-3.5 bg-current rounded-full my-1.5 transition-all duration-300 origin-center group-hover:w-6"></span>
                        <span class="line-3 block h-0.5 w-5 bg-current rounded-full transition-all duration-300 origin-center"></span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Menu mobile -->
        <div id="mobile-menu" class="hidden lg:hidden border-t border-gray-200 bg-white">
            <div class="px-4 py-3 space-y-1">
                <a href="{{ route('home') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-md text-sm font-semibold transition-colors {{ request()->routeIs('home') ? 'bg-red-50 text-yogya-red' : 'text-gray-700 hover:bg-gray-100' }}">
                    <i class="fa-solid fa-calendar-days w-5 text-center"></i> Katalog Event
                </a>
                <a href="{{ route('partnerships.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-md text-sm font-semibold transition-colors {{ request()->routeIs('partnerships.*') ? 'bg-orange-50 text-yogya-orange' : 'text-gray-700 hover:bg-gray-100' }}">
                    <i class="fa-solid fa-handshake w-5 text-center"></i> Kerjasama Event
                </a>
                <a href="{{ route('certificates.search') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-md text-sm font-semibold transition-colors {{ request()->routeIs('certificates.*') ? 'bg-green-50 text-yogya-green' : 'text-gray-700 hover:bg-gray-100' }}">
                    <i class="fa-solid fa-award w-5 text-center"></i> Cek & Verifikasi Sertifikat
                </a>
                @if(session('admin_authenticated'))
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-md text-sm font-semibold bg-yogya-red text-white">
                        <i class="fa-solid fa-gauge w-5 text-center"></i> Panel Admin
                    </a>
                @endif
            </div>

            <!-- Akun pengunjung (mobile; tablet memakai bar atas) -->
            <div class="md:hidden px-4 py-3 border-t border-gray-200 bg-gray-50">
                @auth
                    <div class="flex items-center gap-3 mb-3">
                        <span class="w-9 h-9 rounded-md bg-yogya-yellow text-gray-900 flex items-center justify-center font-bold shrink-0">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        <div class="min-w-0">
                            <div class="font-semibold text-sm text-gray-900 truncate">{{ auth()->user()->name }}</div>
                            <div class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</div>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('user.account') }}" class="flex items-center justify-center gap-2 px-3 py-2.5 rounded-md bg-white border border-gray-300 text-sm font-semibold text-gray-800">
                            <i class="fa-solid fa-ticket text-yogya-red"></i> Tiket Saya
                        </a>
                        <form method="POST" action="{{ route('user.logout') }}">
                            @csrf
                            <button type="submit" class="w-full px-3 py-2.5 rounded-md bg-white border border-gray-300 text-sm font-semibold text-gray-800">Keluar</button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('user.google.redirect') }}" class="flex items-center justify-center gap-2 bg-white border border-gray-300 text-gray-800 px-4 py-2.5 rounded-md text-sm font-semibold">
                        <x-google-logo class="w-4 h-4" /> Masuk dengan Google
                    </a>
                @endauth
            </div>

            <div class="px-4 py-3 border-t border-gray-200 space-y-2 text-xs text-gray-600">
                <div class="flex items-center gap-2">
                    <i class="fa-brands fa-whatsapp text-yogya-green text-sm w-4 text-center"></i>
                    <span>CS WhatsApp: <a href="https://wa.me/6281298765432" target="_blank" class="font-semibold text-gray-800 hover:underline">0812-9876-5432</a></span>
                </div>
                <div class="flex items-start gap-2">
                    <i class="fa-solid fa-location-dot text-yogya-red text-sm w-4 text-center mt-0.5"></i>
                    <span>Jl. Kertabumi No. 43, Karawang Kulon</span>
                </div>
            </div>
        </div>
    </header>

    <!-- Flash Messages -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 px-4 py-3 rounded-md mb-4 text-green-800 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-circle-check"></i>
                    <span class="font-medium text-sm">{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-gray-500 hover:text-gray-800"><i class="fa-solid fa-xmark"></i></button>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 border border-red-200 px-4 py-3 rounded-md mb-4 text-red-800 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <span class="font-medium text-sm">{{ session('error') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-gray-500 hover:text-gray-800"><i class="fa-solid fa-xmark"></i></button>
            </div>
        @endif

        @if(session('info'))
            <div class="bg-yellow-50 border border-yellow-300 px-4 py-3 rounded-md mb-4 text-gray-800 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-circle-info"></i>
                    <span class="font-medium text-sm">{{ session('info') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-gray-500 hover:text-gray-800"><i class="fa-solid fa-xmark"></i></button>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer (Liquid Glass White Theme) -->
    <footer class="relative mt-16 bg-white/80 backdrop-blur-2xl border-t border-gray-200/80 shadow-[0_-10px_35px_rgba(0,0,0,0.03)] overflow-hidden">
        <!-- Ambient Liquid Glass Glow Orbs (Subtle diffused reflections) -->
        <div class="absolute inset-0 pointer-events-none overflow-hidden" aria-hidden="true">
            <div class="absolute -top-16 left-1/4 w-80 h-80 bg-red-100/40 rounded-full blur-3xl"></div>
            <div class="absolute -top-10 right-1/4 w-72 h-72 bg-amber-100/40 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-10 right-12 w-64 h-64 bg-green-100/30 rounded-full blur-3xl"></div>
            <div class="absolute top-1/2 left-10 w-60 h-60 bg-orange-100/30 rounded-full blur-3xl"></div>
        </div>

        <!-- Specular Highlight Top Border Strip -->
        <div class="flex h-0.5 opacity-80 relative z-10">
            <span class="flex-1 bg-yogya-red/70"></span>
            <span class="flex-1 bg-yogya-green/70"></span>
            <span class="flex-1 bg-yogya-yellow/80"></span>
            <span class="flex-1 bg-yogya-orange/70"></span>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Col 1: Store info -->
                <div class="md:col-span-2 space-y-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('logo.png') }}" alt="YOGYA Grand Karawang" class="h-9 sm:h-10 w-auto object-contain">
                        <div class="h-7 w-px bg-gray-300"></div>
                        <img src="{{ asset('event-badge.png') }}" alt="Event" class="h-8 sm:h-9 w-auto object-contain">
                    </div>
                    <p class="text-sm text-gray-600 leading-relaxed max-w-md">
                        Portal resmi pendaftaran kegiatan, workshop, lomba anak, dan komunitas di Yogya Grand Karawang. Dapatkan pengalaman belanja seru dan berhadiah bersama keluarga!
                    </p>
                    <div class="text-xs text-gray-500 space-y-2 pt-1">
                        <div class="flex items-start gap-2.5">
                            <i class="fa-solid fa-location-dot text-yogya-red mt-0.5 shrink-0 text-sm"></i>
                            <span>Jl. Kertabumi No. 43, Karawang Kulon, Kec. Karawang Barat, Kabupaten Karawang, Jawa Barat 41311 (Seberang RS Bayukarta)</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <i class="fa-brands fa-whatsapp text-yogya-green shrink-0 text-sm"></i>
                            <span>Customer Care WhatsApp: <a href="https://wa.me/6281298765432" target="_blank" class="font-semibold text-gray-700 hover:text-yogya-green transition-colors">0812-9876-5432</a></span>
                        </div>
                    </div>
                </div>

                <!-- Col 2: Navigation Links -->
                <div>
                    <h4 class="text-gray-900 font-bold text-sm mb-4 border-l-2 border-yogya-red pl-2.5">Menu Utama</h4>
                    <ul class="space-y-2.5 text-sm">
                        <li>
                            <a href="{{ route('home') }}" class="text-gray-600 hover:text-yogya-red transition-colors inline-flex items-center gap-2">
                                <i class="fa-solid fa-angle-right text-[10px] text-gray-400"></i> Katalog Event
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('certificates.search') }}" class="text-gray-600 hover:text-yogya-red transition-colors inline-flex items-center gap-2">
                                <i class="fa-solid fa-angle-right text-[10px] text-gray-400"></i> Cek & Unduh Sertifikat
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('partnerships.index') }}" class="text-gray-600 hover:text-yogya-red transition-colors inline-flex items-center gap-2">
                                <i class="fa-solid fa-angle-right text-[10px] text-gray-400"></i> Ajukan Kerjasama Event
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('user.account') }}" class="text-gray-600 hover:text-yogya-red transition-colors inline-flex items-center gap-2">
                                <i class="fa-solid fa-angle-right text-[10px] text-gray-400"></i> Tiket Saya
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.scan') }}" class="text-gray-600 hover:text-yogya-red transition-colors inline-flex items-center gap-2">
                                <i class="fa-solid fa-angle-right text-[10px] text-gray-400"></i> Scanner Barcode Tiket
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Col 3: Hours & Social -->
                <div>
                    <h4 class="text-gray-900 font-bold text-sm mb-4 border-l-2 border-yogya-yellow pl-2.5">Jam Operasional</h4>
                    <p class="text-xs text-gray-600 leading-relaxed mb-4">
                        Senin - Minggu: 09:00 - 21:30 WIB<br>
                        Supermarket, Fashion lt 1-2 & FoodLife LT 3.
                    </p>
                    <div class="text-xs font-semibold text-gray-700 mb-2">Ikuti Media Sosial:</div>
                    <div class="flex items-center gap-2.5">
                        <a href="https://instagram.com" target="_blank" class="w-9 h-9 rounded-lg bg-white/90 hover:bg-white border border-gray-200/80 shadow-sm hover:shadow text-gray-700 hover:text-yogya-red flex items-center justify-center transition-all backdrop-blur-md" title="Instagram">
                            <i class="fa-brands fa-instagram text-sm"></i>
                        </a>
                        <a href="https://facebook.com" target="_blank" class="w-9 h-9 rounded-lg bg-white/90 hover:bg-white border border-gray-200/80 shadow-sm hover:shadow text-gray-700 hover:text-yogya-red flex items-center justify-center transition-all backdrop-blur-md" title="Facebook">
                            <i class="fa-brands fa-facebook-f text-sm"></i>
                        </a>
                        <a href="https://tiktok.com" target="_blank" class="w-9 h-9 rounded-lg bg-white/90 hover:bg-white border border-gray-200/80 shadow-sm hover:shadow text-gray-700 hover:text-yogya-red flex items-center justify-center transition-all backdrop-blur-md" title="TikTok">
                            <i class="fa-brands fa-tiktok text-sm"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-gray-200/70 flex flex-col sm:flex-row items-center justify-between text-xs text-gray-500 gap-4">
                <p>&copy; {{ date('Y') }} Yogya Grand Karawang. All rights reserved.</p>
                <p>Jl. Kertabumi No. 43, Karawang Kulon — Sistem Event & Tiket Digital</p>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/countdown.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const menuBtn = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');

            if (menuBtn && mobileMenu) {
                menuBtn.addEventListener('click', function() {
                    const isOpen = menuBtn.classList.toggle('is-active');
                    mobileMenu.classList.toggle('hidden');
                    menuBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
