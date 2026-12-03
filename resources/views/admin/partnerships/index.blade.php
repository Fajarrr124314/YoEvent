@extends('layouts.admin')

@section('title', 'Manajemen Pengajuan Kerjasama Event - Admin Yogya Grand Karawang')
@section('page_title', 'Pengajuan Kerjasama Event')

@section('content')
<div class="space-y-6">

    <!-- Header & Ringkasan -->
    <div class="bg-white rounded-lg p-6 border border-gray-200">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-gray-200">
            <div>
                <div class="inline-flex items-center gap-1.5 bg-red-50 text-yogya-red border border-red-200 px-2.5 py-1 rounded-md text-xs font-semibold mb-2">
                    <i class="fa-solid fa-handshake"></i> Kemitraan Komunitas & Brand
                </div>
                <h1 class="text-xl sm:text-2xl font-bold text-gray-900">
                    Pengajuan Kerjasama Event
                </h1>
                <p class="text-xs text-gray-500 mt-0.5">
                    Tinjau dan tindaklanjuti proposal kegiatan dari komunitas, sekolah, dan instansi.
                </p>
            </div>

            <div class="flex items-center gap-2 self-start sm:self-center">
                <a href="{{ route('partnerships.index') }}" target="_blank"
                   class="bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 px-4 py-2 rounded-md text-xs font-semibold transition-colors flex items-center gap-1.5">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i> Lihat Halaman User
                </a>
            </div>
        </div>

        <!-- Ringkasan Angka -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-5">
            <div class="bg-gray-50 rounded-md p-3.5 border border-gray-200">
                <div class="text-[11px] font-semibold text-gray-500">Total Pengajuan</div>
                <div class="text-xl font-bold text-gray-900 mt-0.5">{{ $stats['total'] }}</div>
            </div>
            <div class="bg-orange-50 rounded-md p-3.5 border border-orange-200">
                <div class="text-[11px] font-semibold text-orange-800">Menunggu Review</div>
                <div class="text-xl font-bold text-orange-800 mt-0.5">{{ $stats['pending'] }}</div>
            </div>
            <div class="bg-yellow-50 rounded-md p-3.5 border border-yellow-300">
                <div class="text-[11px] font-semibold text-gray-700">Sedang Dihubungi</div>
                <div class="text-xl font-bold text-gray-900 mt-0.5">{{ $stats['contacted'] }}</div>
            </div>
            <div class="bg-green-50 rounded-md p-3.5 border border-green-200">
                <div class="text-[11px] font-semibold text-yogya-green">Telah Disetujui</div>
                <div class="text-xl font-bold text-yogya-green mt-0.5">{{ $stats['approved'] }}</div>
            </div>
        </div>
    </div>

    <!-- Toolbar Filter & Pencarian -->
    <div class="bg-white rounded-lg p-4 border border-gray-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <!-- Tab Status -->
        <div class="flex items-center gap-1.5 overflow-x-auto pb-1 md:pb-0 text-xs">
            <a href="{{ route('admin.partnerships.index', ['status' => 'ALL', 'q' => $search]) }}"
               class="px-3 py-1.5 rounded-md font-semibold transition-colors whitespace-nowrap {{ $status === 'ALL' ? 'bg-yogya-red text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                Semua ({{ $stats['total'] }})
            </a>
            <a href="{{ route('admin.partnerships.index', ['status' => 'PENDING', 'q' => $search]) }}"
               class="px-3 py-1.5 rounded-md font-semibold transition-colors whitespace-nowrap {{ $status === 'PENDING' ? 'bg-yogya-orange text-white' : 'bg-orange-50 text-orange-800 hover:bg-orange-100' }}">
                Menunggu ({{ $stats['pending'] }})
            </a>
            <a href="{{ route('admin.partnerships.index', ['status' => 'CONTACTED', 'q' => $search]) }}"
               class="px-3 py-1.5 rounded-md font-semibold transition-colors whitespace-nowrap {{ $status === 'CONTACTED' ? 'bg-yogya-yellow text-gray-900' : 'bg-yellow-50 text-gray-800 hover:bg-yellow-100' }}">
                Dihubungi ({{ $stats['contacted'] }})
            </a>
            <a href="{{ route('admin.partnerships.index', ['status' => 'APPROVED', 'q' => $search]) }}"
               class="px-3 py-1.5 rounded-md font-semibold transition-colors whitespace-nowrap {{ $status === 'APPROVED' ? 'bg-yogya-green text-white' : 'bg-green-50 text-yogya-green hover:bg-green-100' }}">
                Disetujui ({{ $stats['approved'] }})
            </a>
            <a href="{{ route('admin.partnerships.index', ['status' => 'REJECTED', 'q' => $search]) }}"
               class="px-3 py-1.5 rounded-md font-semibold transition-colors whitespace-nowrap {{ $status === 'REJECTED' ? 'bg-yogya-red text-white' : 'bg-red-50 text-yogya-red hover:bg-red-100' }}">
                Ditolak
            </a>
        </div>

        <!-- Form Pencarian -->
        <form action="{{ route('admin.partnerships.index') }}" method="GET" class="flex items-center gap-2">
            <input type="hidden" name="status" value="{{ $status }}">
            <div class="relative w-full sm:w-64">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari instansi, PIC, judul..."
                       class="w-full pl-8 pr-3 py-2 bg-white border border-gray-300 rounded-md text-xs focus:outline-none focus:border-yogya-red">
            </div>
            <button type="submit" class="bg-gray-900 hover:bg-gray-800 text-white px-3 py-2 rounded-md text-xs font-semibold transition-colors">
                Cari
            </button>
            @if($search)
                <a href="{{ route('admin.partnerships.index', ['status' => $status]) }}" class="text-xs text-gray-500 hover:text-yogya-red px-2">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Tabel Pengajuan -->
    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
        @if($partnerships->isEmpty())
            <div class="p-12 text-center">
                <div class="w-14 h-14 rounded-md bg-gray-100 text-gray-400 flex items-center justify-center mx-auto mb-3 text-2xl">
                    <i class="fa-regular fa-folder-open"></i>
                </div>
                <h3 class="font-semibold text-gray-900 text-sm">Belum Ada Pengajuan Kerjasama</h3>
                <p class="text-xs text-gray-500 mt-1 max-w-sm mx-auto">
                    @if($search || $status !== 'ALL')
                        Tidak ditemukan pengajuan dengan filter yang dipilih. Coba reset pencarian Anda.
                    @else
                        Formulir kerjasama dari pengunjung atau komunitas akan muncul di sini.
                    @endif
                </p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200 text-gray-600 font-semibold text-[11px]">
                            <th class="py-3 px-4">Instansi & PIC</th>
                            <th class="py-3 px-4">Rencana Event & Kategori</th>
                            <th class="py-3 px-4">Jadwal & Lokasi</th>
                            <th class="py-3 px-4">Proposal</th>
                            <th class="py-3 px-4 text-center">Status</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($partnerships as $item)
                            <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                                <!-- Instansi & PIC -->
                                <td class="py-3 px-4 align-top">
                                    <div class="font-semibold text-gray-900 text-xs">{{ $item->institution_name }}</div>
                                    <div class="text-gray-600 mt-0.5">PIC: <span class="font-medium">{{ $item->contact_person }}</span></div>
                                    <div class="mt-1 flex items-center gap-1.5 text-[11px]">
                                        <a href="https://wa.me/{{ $item->clean_phone }}?text=Halo%20Kak%20{{ urlencode($item->contact_person) }}%20dari%20{{ urlencode($item->institution_name) }},%20kami%20dari%20Tim%20Manajemen%20Event%20Yogya%20Grand%20Karawang%20ingin%20menindaklanjuti%20pengajuan%20kerjasama%20event%20'{{ urlencode($item->event_title) }}'."
                                           target="_blank"
                                           class="inline-flex items-center gap-1 text-yogya-green hover:text-yogya-greendark font-semibold bg-green-50 px-2 py-0.5 rounded-md hover:bg-green-100 transition-colors">
                                            <i class="fa-brands fa-whatsapp"></i> {{ $item->phone }}
                                        </a>
                                    </div>
                                    @if($item->email)
                                        <div class="text-[11px] text-gray-500 mt-0.5">{{ $item->email }}</div>
                                    @endif
                                </td>

                                <!-- Event & Kategori -->
                                <td class="py-3 px-4 align-top">
                                    <div class="font-semibold text-gray-900 text-xs">{{ $item->event_title }}</div>
                                    <span class="inline-block mt-1 bg-gray-100 text-gray-700 px-2 py-0.5 rounded-md text-[10px] font-semibold">
                                        {{ $item->category }}
                                    </span>
                                    <p class="text-gray-500 text-[11px] mt-1.5 line-clamp-2" title="{{ $item->description }}">
                                        {{ $item->description }}
                                    </p>
                                </td>

                                <!-- Jadwal & Lokasi -->
                                <td class="py-3 px-4 align-top whitespace-nowrap">
                                    <div class="font-medium text-gray-800">
                                        <i class="fa-regular fa-calendar text-gray-400 mr-1"></i> {{ $item->formatted_estimated_date }}
                                    </div>
                                    <div class="text-[11px] text-gray-600 mt-1">
                                        <i class="fa-solid fa-location-dot text-yogya-red mr-1"></i> {{ $item->preferred_location }}
                                    </div>
                                    @if($item->estimated_participants)
                                        <div class="text-[11px] text-gray-500 mt-0.5">
                                            <i class="fa-solid fa-users mr-1"></i> {{ $item->estimated_participants }}
                                        </div>
                                    @endif
                                </td>

                                <!-- Berkas Proposal -->
                                <td class="py-3 px-4 align-top whitespace-nowrap">
                                    @if($item->proposal_path)
                                        <a href="{{ asset('storage/' . $item->proposal_path) }}" target="_blank"
                                           class="inline-flex items-center gap-1.5 bg-white hover:bg-gray-50 text-gray-700 font-semibold px-2.5 py-1 rounded-md text-[11px] transition-colors border border-gray-300">
                                            <i class="fa-solid fa-file-arrow-down"></i> Unduh File
                                        </a>
                                    @else
                                        <span class="text-gray-400 text-[11px]">Tanpa Berkas</span>
                                    @endif
                                </td>

                                <!-- Badge Status -->
                                <td class="py-3 px-4 align-top text-center whitespace-nowrap">
                                    @php $badge = $item->status_badge; @endphp
                                    <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md font-semibold text-[11px] {{ $badge['bg'] }} {{ $badge['text'] }}">
                                        <i class="fa-solid {{ $badge['icon'] }}"></i> {{ $badge['label'] }}
                                    </span>
                                    <div class="text-[11px] text-gray-400 mt-1">
                                        {{ $item->created_at->diffForHumans() }}
                                    </div>
                                </td>

                                <!-- Tombol Aksi -->
                                <td class="py-3 px-4 align-top text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <!-- Detail & Ubah Status -->
                                        <button type="button" onclick="openDetailModal({{ json_encode($item) }})"
                                                class="w-7 h-7 rounded-md bg-gray-100 hover:bg-gray-200 text-gray-700 flex items-center justify-center transition-colors"
                                                title="Lihat Detail & Perbarui Status">
                                            <i class="fa-solid fa-eye text-xs"></i>
                                        </button>

                                        <!-- WhatsApp Langsung -->
                                        <a href="https://wa.me/{{ $item->clean_phone }}?text=Halo%20Kak%20{{ urlencode($item->contact_person) }}%20dari%20{{ urlencode($item->institution_name) }},%20kami%20dari%20Tim%20Manajemen%20Event%20Yogya%20Grand%20Karawang%20ingin%20menindaklanjuti%20pengajuan%20kerjasama%20event%20'{{ urlencode($item->event_title) }}'."
                                           target="_blank"
                                           class="w-7 h-7 rounded-md bg-green-50 hover:bg-green-100 text-yogya-green flex items-center justify-center transition-colors"
                                           title="Chat PIC via WhatsApp">
                                            <i class="fa-brands fa-whatsapp text-xs"></i>
                                        </a>

                                        <!-- Hapus (dengan modal konfirmasi) -->
                                        <button type="button" onclick="confirmDeletePartnership({{ $item->id }}, '{{ addslashes($item->institution_name) }}')"
                                                class="w-7 h-7 rounded-md bg-red-50 hover:bg-red-100 text-yogya-red flex items-center justify-center transition-colors"
                                                title="Hapus Pengajuan">
                                            <i class="fa-solid fa-trash-can text-xs"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($partnerships->hasPages())
                <div class="p-4 border-t border-gray-200">
                    {{ $partnerships->links() }}
                </div>
            @endif
        @endif
    </div>

</div>

<!-- MODAL DETAIL & UBAH STATUS -->
<div id="detail-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
    <div class="bg-white rounded-lg max-w-lg w-full p-6 border border-gray-200 max-h-[90vh] overflow-y-auto">

        <div class="flex items-center justify-between pb-3 border-b border-gray-200">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-md bg-red-50 text-yogya-red flex items-center justify-center text-sm">
                    <i class="fa-solid fa-file-lines"></i>
                </div>
                <h3 class="font-bold text-base text-gray-900">Detail Kerjasama Event</h3>
            </div>
            <button onclick="closeDetailModal()" class="w-8 h-8 rounded-md text-gray-400 hover:text-gray-700 hover:bg-gray-100 flex items-center justify-center transition-colors">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="status-update-form" method="POST" class="mt-4 space-y-4">
            @csrf
            @method('PATCH')

            <!-- Detail Pengajuan -->
            <div class="bg-gray-50 p-4 rounded-md border border-gray-200 space-y-2 text-xs">
                <div class="flex justify-between">
                    <span class="text-gray-500 font-medium">Instansi / Komunitas:</span>
                    <span id="modal-instansi" class="font-semibold text-gray-900 text-right"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500 font-medium">Penanggung Jawab (PIC):</span>
                    <span id="modal-pic" class="font-semibold text-gray-800 text-right"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500 font-medium">Nomor WhatsApp:</span>
                    <span id="modal-phone" class="font-mono font-semibold text-yogya-green text-right"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500 font-medium">Judul Event:</span>
                    <span id="modal-title" class="font-semibold text-gray-900 text-right"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500 font-medium">Pilihan Venue:</span>
                    <span id="modal-venue" class="font-medium text-gray-700 text-right"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500 font-medium">Rencana Tanggal:</span>
                    <span id="modal-date" class="font-medium text-gray-700 text-right"></span>
                </div>
                <div class="pt-2 border-t border-gray-200">
                    <span class="text-gray-500 font-medium block mb-1">Kebutuhan Fasilitas:</span>
                    <div id="modal-facilities" class="flex flex-wrap gap-1"></div>
                </div>
                <div class="pt-2 border-t border-gray-200">
                    <span class="text-gray-500 font-medium block mb-1">Deskripsi & Konsep Acara:</span>
                    <p id="modal-desc" class="text-gray-700 leading-relaxed bg-white p-2.5 rounded-md border border-gray-200"></p>
                </div>
            </div>

            <!-- Ubah Status -->
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Perbarui Status Pengajuan:</label>
                <select name="status" id="modal-status-select" class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-xs font-semibold focus:outline-none focus:border-yogya-red">
                    <option value="PENDING">PENDING (Menunggu Review)</option>
                    <option value="CONTACTED">CONTACTED (Sedang Dihubungi Tim)</option>
                    <option value="APPROVED">APPROVED (Disetujui / Deal)</option>
                    <option value="REJECTED">REJECTED (Ditolak / Batal)</option>
                </select>
            </div>

            <!-- Catatan Admin -->
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Catatan Internal Admin (Opsional):</label>
                <textarea name="admin_notes" id="modal-admin-notes" rows="2" placeholder="Tulis catatan hasil komunikasi dengan PIC..."
                          class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-xs focus:outline-none focus:border-yogya-red"></textarea>
            </div>

            <!-- Aksi Footer -->
            <div class="flex items-center justify-end gap-2 pt-2 border-t border-gray-200">
                <button type="button" onclick="closeDetailModal()" class="px-4 py-2 bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 font-semibold text-xs rounded-md transition-colors">
                    Tutup
                </button>
                <button type="submit" class="px-4 py-2 bg-yogya-red hover:bg-yogya-reddark text-white font-semibold text-xs rounded-md transition-colors flex items-center gap-1.5">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Status
                </button>
            </div>
        </form>

    </div>
</div>

<!-- Form Hapus Tersembunyi -->
<form id="delete-partnership-form" method="POST" class="hidden">
    @csrf
    @method('DELETE')
</form>

@push('scripts')
<script>
    function openDetailModal(item) {
        document.getElementById('modal-instansi').textContent = item.institution_name;
        document.getElementById('modal-pic').textContent = item.contact_person;
        document.getElementById('modal-phone').textContent = item.phone;
        document.getElementById('modal-title').textContent = item.event_title;
        document.getElementById('modal-venue').textContent = item.preferred_location;
        document.getElementById('modal-date').textContent = item.estimated_date ? item.estimated_date : 'Tentatif / Belum Ditentukan';
        document.getElementById('modal-desc').textContent = item.description;

        const facContainer = document.getElementById('modal-facilities');
        facContainer.innerHTML = '';
        if (item.facility_needs && item.facility_needs.length) {
            item.facility_needs.forEach(f => {
                const span = document.createElement('span');
                span.className = 'bg-gray-100 text-gray-700 px-2 py-0.5 rounded-md text-[10px] font-semibold';
                span.textContent = f;
                facContainer.appendChild(span);
            });
        } else {
            facContainer.innerHTML = '<span class="text-gray-400 italic">Tidak ada permintaan fasilitas khusus</span>';
        }

        document.getElementById('modal-status-select').value = item.status;
        document.getElementById('modal-admin-notes').value = item.admin_notes || '';

        const form = document.getElementById('status-update-form');
        form.action = `{{ url('admin/partnerships') }}/${item.id}/status`;

        document.getElementById('detail-modal').classList.remove('hidden');
    }

    function closeDetailModal() {
        document.getElementById('detail-modal').classList.add('hidden');
    }

    function confirmDeletePartnership(id, instansi) {
        showConfirmModal({
            title: 'Hapus Pengajuan Kerjasama?',
            message: `Apakah Anda yakin ingin menghapus data pengajuan kerjasama dari "${instansi}"? Tindakan ini tidak dapat dibatalkan.`,
            type: 'danger',
            icon: 'fa-solid fa-trash-can',
            confirmText: 'Ya, Hapus Data',
            cancelText: 'Batal',
            onConfirm: function() {
                const form = document.getElementById('delete-partnership-form');
                form.action = `{{ url('admin/partnerships') }}/${id}`;
                form.submit();
            }
        });
    }
</script>
@endpush
@endsection
