@extends('layouts.admin')

@section('title', 'Edit Event - ' . $event->title)
@section('page_title', 'Edit Data Event')

@section('content')
<div class="max-w-4xl mx-auto space-y-5">

    <!-- Quick Share & QR Banner for this Event -->
    <div class="bg-white rounded-lg border border-gray-200 p-4 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-orange-50 text-yogya-orange flex items-center justify-center text-lg shrink-0">
                <i class="fa-solid fa-qrcode"></i>
            </div>
            <div>
                <h4 class="font-bold text-sm text-gray-900 leading-tight">Link & QR Code Promosi Event</h4>
                <p class="text-xs text-gray-500 font-mono truncate max-w-sm sm:max-w-md">{{ route('events.show', $event->slug) }}</p>
            </div>
        </div>
        <div class="flex items-center gap-2 w-full sm:w-auto">
            <a href="{{ route('admin.events.qr_svg', ['id' => $event->id, 'download' => 1]) }}" download
               class="flex-1 sm:flex-none inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 rounded-md font-bold text-xs transition-colors shadow-sm"
               title="Unduh file QR Code SVG">
                <i class="fa-solid fa-download text-yogya-red"></i> <span>Unduh QR (SVG)</span>
            </a>
            <a href="{{ route('events.show', $event->slug) }}" target="_blank"
               class="flex-1 sm:flex-none inline-flex items-center justify-center gap-1.5 px-3.5 py-2 bg-yogya-red hover:bg-yogya-reddark text-white rounded-md font-bold text-xs transition-colors shadow-sm">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> <span>Buka Halaman</span>
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6 sm:p-8">

        <form action="{{ route('admin.events.update', $event->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Section 1: Informasi Utama -->
            <div>
                <h3 class="text-sm font-semibold text-gray-900 border-b border-gray-200 pb-2 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-circle-info"></i> 1. Informasi Utama Event
                </h3>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Judul Event <span class="text-yogya-red">*</span></label>
                        <input type="text" name="title" value="{{ old('title', $event->title) }}" required
                               class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-yogya-red">
                        @error('title') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kategori <span class="text-yogya-red">*</span></label>
                            <select name="category" required class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-yogya-red">
                                <option value="Olahraga & Sehat" {{ $event->category === 'Olahraga & Sehat' ? 'selected' : '' }}>Olahraga & Sehat</option>
                                <option value="Anak & Keluarga" {{ $event->category === 'Anak & Keluarga' ? 'selected' : '' }}>Anak & Keluarga</option>
                                <option value="Kuliner & Lifestyle" {{ $event->category === 'Kuliner & Lifestyle' ? 'selected' : '' }}>Kuliner & Lifestyle</option>
                                <option value="Komunitas & Seni" {{ $event->category === 'Komunitas & Seni' ? 'selected' : '' }}>Komunitas & Seni</option>
                                <option value="Promo & Belanja" {{ $event->category === 'Promo & Belanja' ? 'selected' : '' }}>Promo & Belanja</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status Publikasi <span class="text-yogya-red">*</span></label>
                            <select name="status" required class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-yogya-red">
                                <option value="UPCOMING" {{ $event->status === 'UPCOMING' ? 'selected' : '' }}>UPCOMING (Buka Pendaftaran)</option>
                                <option value="ONGOING" {{ $event->status === 'ONGOING' ? 'selected' : '' }}>ONGOING (Sedang Berlangsung)</option>
                                <option value="COMPLETED" {{ $event->status === 'COMPLETED' ? 'selected' : '' }}>COMPLETED (Selesai)</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Singkat (Ringkasan Cuplikan)</label>
                        <input type="text" name="short_desc" value="{{ old('short_desc', $event->short_desc) }}"
                               class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-yogya-red">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Lengkap <span class="text-yogya-red">*</span></label>
                        <textarea name="description" rows="5" required
                                  class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-yogya-red">{{ old('description', $event->description) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Section 2: Banner Gambar -->
            <div class="pt-4 border-t border-gray-100">
                <h3 class="text-sm font-semibold text-gray-900 border-b border-gray-200 pb-2 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-image"></i> 2. Banner / Poster Event
                </h3>

                <div class="mb-3 flex items-center gap-4">
                    <img src="{{ $event->banner_src }}" alt="Current Banner" class="w-28 h-20 object-cover rounded-md border border-gray-200">
                    <div class="text-xs text-gray-500">
                        <span class="font-bold text-gray-800">Banner Saat Ini</span><br>
                        Unggah file baru di bawah ini jika ingin mengganti poster banner.
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Ganti File Banner (JPG, PNG, WEBP)</label>
                        <input type="file" name="banner_image" accept="image/*"
                               class="w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-yogya-red file:text-white bg-gray-50 border border-gray-300 rounded-md p-1.5">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Atau URL Banner Online</label>
                        <input type="url" name="banner_url" value="{{ old('banner_url', $event->banner_url) }}"
                               class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-yogya-red">
                    </div>
                </div>
            </div>

            <!-- Section 3: Waktu, Lokasi & Kuota -->
            <div class="pt-4 border-t border-gray-100">
                <h3 class="text-sm font-semibold text-gray-900 border-b border-gray-200 pb-2 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-clock"></i> 3. Jadwal, Lokasi & Kuota
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Event <span class="text-yogya-red">*</span></label>
                        <input type="date" name="event_date" value="{{ old('event_date', optional($event->event_date)->format('Y-m-d')) }}" required
                               class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-yogya-red">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jam Mulai <span class="text-yogya-red">*</span></label>
                        <input type="text" name="start_time" value="{{ old('start_time', $event->start_time) }}" required
                               class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-yogya-red">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jam Selesai <span class="text-yogya-red">*</span></label>
                        <input type="text" name="end_time" value="{{ old('end_time', $event->end_time) }}" required
                               class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-yogya-red">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Lokasi Detail di Yogya Grand Karawang <span class="text-yogya-red">*</span></label>
                        <input type="text" name="location" value="{{ old('location', $event->location) }}" required
                               class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-yogya-red">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Maksimal Kuota Peserta <span class="text-yogya-red">*</span></label>
                        <input type="number" name="quota" value="{{ old('quota', $event->quota) }}" min="1" required
                               class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-yogya-red">
                    </div>
                </div>

                <!-- Jadwal Otomatis Buka & Tutup Pendaftaran (Countdown) -->
                <div class="mt-4 p-4 rounded-lg bg-orange-50 border border-orange-200">
                    <div class="flex items-center gap-2 mb-1.5">
                        <i class="fa-solid fa-hourglass-half text-sm"></i>
                        <span class="text-xs font-bold text-orange-800">Jadwal Buka & Tutup Pendaftaran Otomatis (Countdown Timer)</span>
                    </div>
                    <p class="text-[11px] text-orange-800 mb-3 leading-relaxed">
                        Atur jadwal buka dan tutup pendaftaran secara otomatis. Sistem akan menampilkan jam hitung mundur di web pengunjung & panel admin. (Kosongkan jika ingin langsung dibuka tanpa batas).
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                <i class="fa-regular fa-clock mr-1"></i> Waktu Pendaftaran Dibuka (Otomatis)
                            </label>
                            <input type="datetime-local" name="registration_opens_at" value="{{ old('registration_opens_at', optional($event->registration_opens_at)->format('Y-m-d\TH:i')) }}"
                                   class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-md text-xs font-bold focus:outline-none focus:ring-2 focus:ring-yogya-red">
                            <span class="text-[10px] text-gray-500 mt-0.5 block">Jika di masa depan, status akan "Segera Dibuka" disertai hitung mundur.</span>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                <i class="fa-solid fa-lock mr-1"></i> Waktu Pendaftaran Ditutup (Otomatis)
                            </label>
                            <input type="datetime-local" name="registration_closes_at" value="{{ old('registration_closes_at', optional($event->registration_closes_at)->format('Y-m-d\TH:i')) }}"
                                   class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-md text-xs font-bold focus:outline-none focus:ring-2 focus:ring-yogya-red">
                            <span class="text-[10px] text-gray-500 mt-0.5 block">Saat jam ini tercapai, pendaftaran otomatis terkunci dan formulir ditutup.</span>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kontak Person / Panitia</label>
                    <input type="text" name="organizer_contact" value="{{ old('organizer_contact', $event->organizer_contact) }}"
                           class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-yogya-red">
                </div>
            </div>

            <!-- Section 4: Event Berbayar & Info Pembayaran -->
            <div class="pt-4 border-t border-gray-100">
                <h3 class="text-sm font-semibold text-gray-900 border-b border-gray-200 pb-2 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-credit-card"></i> 4. Pengaturan Event Berbayar
                </h3>

                <div class="p-4 bg-gray-50 border border-gray-200 rounded-md space-y-4">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" id="is_paid" name="is_paid" value="1" {{ old('is_paid', $event->is_paid) ? 'checked' : '' }}
                               onchange="document.getElementById('paid_box').classList.toggle('hidden', !this.checked)"
                               class="w-4 h-4 text-yogya-red rounded focus:ring-yogya-red">
                        <span class="font-bold text-sm text-gray-900">Event Berbayar (Wajibkan Pembayaran & Upload Bukti Transfer)</span>
                    </label>

                    <div id="paid_box" class="{{ old('is_paid', $event->is_paid) ? '' : 'hidden' }} space-y-4 pt-2 border-t border-gray-200">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Harga Tiket Pendaftaran (Rp)</label>
                            <input type="number" name="price" value="{{ old('price', $event->price) }}" min="0"
                                   class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-yogya-red">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Rekening Bank / QRIS</label>
                            <textarea name="payment_bank_info" rows="3"
                                      class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-yogya-red">{{ old('payment_bank_info', $event->payment_bank_info) }}</textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Petunjuk Pembayaran</label>
                            <textarea name="payment_instructions" rows="2"
                                      class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-yogya-red">{{ old('payment_instructions', $event->payment_instructions) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 5: Sertifikat & Template Kustom -->
            <div class="pt-4 border-t border-gray-100">
                <h3 class="text-sm font-semibold text-gray-900 border-b border-gray-200 pb-2 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-award"></i> 5. Pengaturan E-Sertifikat & Template Desain Kustom
                </h3>

                <div class="p-4 bg-gray-50 border border-gray-200 rounded-md space-y-4">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="certificate_ready" value="1" {{ old('certificate_ready', $event->certificate_ready) ? 'checked' : '' }}
                               class="w-4 h-4 text-yogya-green rounded focus:ring-yogya-green">
                        <span class="font-bold text-sm text-gray-900">Aktifkan Penerbitan Sertifikat Otomatis saat Peserta Check-in</span>
                    </label>

                    @if($event->certificate_template_path)
                        <div class="text-xs text-yogya-green font-semibold flex items-center gap-2">
                            <i class="fa-solid fa-circle-check"></i> Template background kustom saat ini sudah terpasang.
                        </div>
                    @endif

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Ganti Template Sertifikat Kustom (JPG/PNG)</label>
                        <input type="file" name="certificate_template" accept="image/*"
                               class="w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-yogya-green file:text-white bg-white border border-gray-300 rounded-md p-1.5">
                    </div>
                </div>
            </div>

            <!-- Section 6: Dynamic Form Fields Builder -->
            <div class="pt-4 border-t border-gray-100">
                <h3 class="text-sm font-semibold text-gray-900 border-b border-gray-200 pb-2 mb-2 flex items-center justify-between">
                    <span class="flex items-center gap-2"><i class="fa-solid fa-sliders"></i> 6. Kolom Pendaftaran Tambahan (Custom Fields)</span>
                    <button type="button" onclick="addField()" class="text-xs bg-yogya-green text-white px-3 py-1 rounded-lg font-bold">
                        <i class="fa-solid fa-plus mr-1"></i> Tambah Kolom
                    </button>
                </h3>

                <div id="fields_container" class="space-y-3">
                    <!-- Fields dynamically injected via JS -->
                </div>

                <input type="hidden" name="custom_fields_json" id="custom_fields_json" value="{{ json_encode($event->custom_fields ?? []) }}">
            </div>

            <!-- Section 7: Syarat & Fasilitas -->
            <div class="pt-4 border-t border-gray-100">
                <h3 class="text-sm font-semibold text-gray-900 border-b border-gray-200 pb-2 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-list-check"></i> 7. Syarat & Fasilitas
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Fasilitas & Keuntungan (Satu per baris)</label>
                        <textarea name="benefits" rows="4"
                                  class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-yogya-red">{{ old('benefits', implode("\n", $event->benefits ?? [])) }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Syarat & Ketentuan (Satu per baris)</label>
                        <textarea name="terms" rows="4"
                                  class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-yogya-red">{{ old('terms', implode("\n", $event->terms ?? [])) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pt-6 border-t border-gray-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.events.index') }}" class="px-5 py-2.5 rounded-md border border-gray-300 text-gray-700 text-xs font-bold hover:bg-gray-50">
                    Batal
                </a>
                <button type="submit" onclick="serializeFields()" class="bg-yogya-red hover:bg-yogya-reddark text-white px-6 py-2.5 rounded-md text-xs font-bold">
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>

</div>

@push('scripts')
<script>
    let customFields = {!! json_encode($event->custom_fields ?? []) !!};

    function renderFields() {
        const container = document.getElementById('fields_container');
        if (customFields.length === 0) {
            container.innerHTML = '<p class="text-xs text-gray-400 italic">Belum ada kolom khusus tambahan.</p>';
            return;
        }

        container.innerHTML = customFields.map((f, idx) => `
            <div class="p-3 bg-gray-50 border border-gray-200 rounded-md flex items-center gap-3">
                <div class="flex-1 grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <input type="text" placeholder="Label Kolom" value="${f.label}"
                           onchange="updateField(${idx}, 'label', this.value)"
                           class="px-2.5 py-1.5 bg-white border border-gray-300 rounded-lg text-xs font-semibold">
                    <select onchange="updateField(${idx}, 'type', this.value)" class="px-2.5 py-1.5 bg-white border border-gray-300 rounded-lg text-xs">
                        <option value="text" ${f.type === 'text' ? 'selected' : ''}>Teks Singkat</option>
                        <option value="select" ${f.type === 'select' ? 'selected' : ''}>Pilihan Dropdown</option>
                        <option value="number" ${f.type === 'number' ? 'selected' : ''}>Angka</option>
                    </select>
                    <input type="text" placeholder="Opsi (dipisah koma jika dropdown)" value="${(f.options || []).join(', ')}"
                           onchange="updateField(${idx}, 'options', this.value)"
                           class="px-2.5 py-1.5 bg-white border border-gray-300 rounded-lg text-xs">
                </div>
                <label class="flex items-center gap-1 text-[11px] font-bold text-gray-600">
                    <input type="checkbox" ${f.required ? 'checked' : ''} onchange="updateField(${idx}, 'required', this.checked)"> Wajib
                </label>
                <button type="button" onclick="removeField(${idx})" class="text-red-500 hover:text-red-700 p-1">
                    <i class="fa-solid fa-trash-can"></i>
                </button>
            </div>
        `).join('');
    }

    function addField() {
        const id = 'field_' + Date.now();
        customFields.push({ id, label: '', type: 'text', required: true, options: [] });
        renderFields();
    }

    function removeField(idx) {
        customFields.splice(idx, 1);
        renderFields();
    }

    function updateField(idx, prop, val) {
        if (prop === 'options') {
            customFields[idx].options = val.split(',').map(s => s.trim()).filter(Boolean);
        } else {
            customFields[idx][prop] = val;
            if (prop === 'label' && !customFields[idx].id) {
                customFields[idx].id = val.toLowerCase().replace(/[^a-z0-9]/g, '_');
            }
        }
    }

    function serializeFields() {
        document.getElementById('custom_fields_json').value = JSON.stringify(customFields);
    }

    renderFields();
</script>
@endpush
@endsection

