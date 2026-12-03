@extends('layouts.admin')

@section('title', 'Arsip Acara - Admin Yogya Grand Karawang')
@section('page_title', 'Arsip Acara')

@section('content')
<div class="space-y-4">

    <!-- Penjelasan & pencarian -->
    <div class="bg-white rounded-lg p-5 border border-gray-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="max-w-2xl">
            <h1 class="text-base font-bold text-gray-900 flex items-center gap-2">
                <i class="fa-solid fa-box-archive text-gray-600"></i> Arsip Acara
            </h1>
            <p class="text-xs text-gray-600 mt-1">
                Acara di sini tidak tampil lagi di web pengunjung dan daftar event. Data peserta tetap tersimpan, dan
                <strong>sertifikatnya tetap berlaku</strong>: bisa dicek keasliannya, diunduh peserta dari menu Tiket Saya, dan diunduh admin.
            </p>
        </div>
        <form method="GET" action="{{ route('admin.events.archived') }}" class="flex gap-2 w-full md:w-auto">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul acara..."
                   class="w-full md:w-64 px-3 py-2 bg-white border border-gray-300 rounded-md text-xs focus:outline-none focus:border-yogya-red">
            <button type="submit" class="bg-white hover:bg-gray-50 border border-gray-300 text-gray-700 px-3 py-2 rounded-md text-xs font-semibold transition-colors">
                Cari
            </button>
        </form>
    </div>

    <!-- Daftar acara arsip -->
    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-50 text-gray-600 font-bold text-[10px] border-b border-gray-200">
                    <tr>
                        <th class="p-4">Acara</th>
                        <th class="p-4">Peserta</th>
                        <th class="p-4">Sertifikat</th>
                        <th class="p-4">Diarsipkan</th>
                        <th class="p-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($events as $event)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="p-4">
                                <div class="font-bold text-gray-900 text-sm">{{ $event->title }}</div>
                                <div class="text-[11px] text-gray-500">{{ $event->category }} &middot; {{ $event->formatted_date }}</div>
                            </td>
                            <td class="p-4">
                                <div class="font-semibold text-gray-900">{{ $event->registrations_count }} terdaftar</div>
                                <div class="text-[11px] text-gray-500">{{ $event->checked_in_count }} hadir</div>
                            </td>
                            <td class="p-4">
                                @if($event->certificates_count > 0)
                                    <span class="inline-flex items-center gap-1 bg-green-100 text-green-800 px-2 py-0.5 rounded font-bold text-[10px]">
                                        <i class="fa-solid fa-award"></i> {{ $event->certificates_count }} berlaku
                                    </span>
                                @else
                                    <span class="text-gray-400 text-[11px]">Belum ada</span>
                                @endif
                            </td>
                            <td class="p-4 text-gray-600">
                                {{ $event->archived_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i') }}
                            </td>
                            <td class="p-4 text-right whitespace-nowrap space-x-1">
                                <a href="{{ route('admin.registrations.index', ['event_id' => $event->id]) }}" title="Lihat data peserta"
                                   class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-md bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 font-semibold text-xs transition-colors">
                                    <i class="fa-solid fa-users"></i> Peserta
                                </a>
                                @if($event->certificates_count > 0)
                                    <a href="{{ route('admin.certificates.print_hub', ['event_id' => $event->id]) }}" title="Unduh ZIP atau kirim sertifikat ke WhatsApp"
                                       class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-md bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 font-semibold text-xs transition-colors">
                                        <i class="fa-solid fa-award text-yogya-orange"></i> Sertifikat
                                    </a>
                                @endif
                                <form action="{{ route('admin.events.restore', $event->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" title="Tampilkan lagi di daftar event"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-md bg-green-50 text-yogya-green hover:bg-yogya-green hover:text-white font-semibold text-xs transition-colors">
                                        <i class="fa-solid fa-rotate-left"></i> Pulihkan
                                    </button>
                                </form>
                                @if($event->certificates_count == 0)
                                    <form id="delete_event_form_{{ $event->id }}" action="{{ route('admin.events.destroy', $event->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDeleteEvent('{{ $event->id }}', @js($event->title))" title="Hapus permanen"
                                                class="p-1.5 rounded-md bg-red-50 text-yogya-red hover:bg-yogya-red hover:text-white transition-colors">
                                            <i class="fa-solid fa-trash-can text-xs"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-gray-400">
                                {{ $search !== '' ? 'Tidak ada acara arsip yang cocok.' : 'Belum ada acara yang diarsipkan.' }}
                            </td>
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

    <p class="text-[11px] text-gray-500">
        Hapus permanen hanya tersedia untuk acara yang belum punya sertifikat (misalnya salah input). Acara yang sudah punya sertifikat tetap di arsip supaya sertifikatnya tidak hilang.
    </p>
</div>

@push('scripts')
<script>
    function escapeHtmlText(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function confirmDeleteEvent(id, title) {
        showConfirmModal({
            title: 'Hapus permanen?',
            message: `Acara <strong>"${escapeHtmlText(title)}"</strong> beserta data pendaftarannya akan dihapus permanen.<br><span class="text-yogya-red font-semibold text-[11px] mt-1 block">Tindakan ini tidak bisa dibatalkan.</span>`,
            type: 'danger',
            icon: 'fa-solid fa-trash-can',
            confirmText: 'Ya, Hapus Permanen',
            cancelText: 'Batal',
            onConfirm: () => {
                document.getElementById('delete_event_form_' + id).submit();
            }
        });
    }
</script>
@endpush
@endsection
