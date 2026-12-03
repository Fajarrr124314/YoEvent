<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Event Yogya Grand Karawang</title>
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
    <style>
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background-color: #F3F4F6;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

    <div class="max-w-md w-full bg-white rounded-lg p-8 border border-gray-200">

        <!-- Logo & Title -->
        <div class="text-center mb-8">
            <div class="flex items-center justify-center gap-3 mb-4">
                <img src="{{ asset('logo.png') }}" alt="Yogya Grand Karawang" class="h-11 w-auto">
                <div class="h-8 w-px bg-gray-200"></div>
                <img src="{{ asset('event-badge.png') }}" alt="Event" class="h-10 w-auto">
            </div>
            <h1 class="text-xl font-bold text-gray-900">Panel Manajemen Event</h1>
            <p class="text-xs text-gray-500 mt-1">Yogya Grand Karawang • Jl. Kertabumi No. 43</p>
        </div>

        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-800 rounded-md px-4 py-3 text-sm mb-5 flex items-center gap-2">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if(session('info'))
            <div class="bg-yellow-50 border border-yellow-300 text-gray-800 rounded-md px-4 py-3 text-sm mb-5 flex items-center gap-2">
                <i class="fa-solid fa-circle-info"></i>
                <span>{{ session('info') }}</span>
            </div>
        @endif

        <!-- Login Google -->
        <div class="space-y-4">
            <p class="text-sm text-gray-700 text-center">Masuk menggunakan akun Google admin yang sudah terdaftar.</p>

            <a href="{{ route('user.google.redirect') }}"
               class="w-full flex items-center justify-center gap-3 bg-white hover:bg-gray-50 text-gray-800 border border-gray-300 py-2.5 rounded-md font-semibold text-sm transition-colors">
                <x-google-logo class="w-5 h-5" />
                Masuk dengan Google
            </a>
        </div>

        <div class="mt-8 pt-6 border-t border-gray-100 text-center">
            <a href="{{ route('home') }}" class="text-xs font-bold text-gray-500 hover:text-yogya-red transition-colors inline-flex items-center gap-1.5">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Katalog Pengunjung
            </a>
        </div>

    </div>

</body>
</html>
