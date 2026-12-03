@extends('layouts.app')

@section('title', 'Kerjasama & Kolaborasi Event - Yogya Grand Karawang')

@section('content')
<div class="space-y-12 pb-16">

    <!-- HERO SECTION -->
    <section class="bg-white border-b border-gray-200 py-12 md:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <div class="inline-flex items-center gap-2 bg-red-50 text-yogya-red border border-red-200 px-3.5 py-1.5 rounded-md text-xs font-bold mb-4 ">
                    <i class="fa-solid fa-handshake"></i> Kolaborasi & Kemitraan Resmi
                </div>
                <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold text-gray-900 tracking-tight leading-tight mb-4">
                    Wujudkan Event Sukses Anda di <span class="text-yogya-red">Yogya Grand Karawang</span>
                </h1>
                <p class="text-base sm:text-lg text-gray-600 leading-relaxed mb-6">
                    Buka peluang kerjasama penyelenggaraan event, kompetisi kreatif, festival komunitas, pameran, dan kegiatan inspiratif lainnya di pusat keramaian paling strategis di Kota Karawang.
                </p>

                <div class="flex flex-wrap items-center gap-3">
                    <a href="#form-kerjasama" class="bg-yogya-red hover:bg-yogya-reddark text-white px-6 py-3.5 rounded-md font-bold text-sm transition-colors flex items-center gap-2 ">
                        <i class="fa-solid fa-file-pen"></i> Ajukan Kerjasama Sekarang
                    </a>
                    <a href="https://wa.me/6281298765432?text=Halo%20Tim%20Event%20Yogya%20Grand%20Karawang,%20saya%20tertarik%20untuk%20mengajukan%20kerjasama%20event." target="_blank"
                       class="bg-yogya-green hover:bg-yogya-greendark text-white px-6 py-3.5 rounded-md font-bold text-sm transition-colors flex items-center gap-2 ">
                        <i class="fa-brands fa-whatsapp text-lg"></i> Konsultasi via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- KEY ADVANTAGES SECTION -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <div class="text-xs font-bold text-yogya-red mb-1">Keuntungan Bermitra</div>
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900">Mengapa Mengadakan Event Bersama Kami?</h2>
            <p class="text-sm text-gray-500 mt-2">Dukungan komprehensif dari Yogya Grand Karawang untuk memastikan kegiatan Anda berjalan lancar dan berkesan.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Advantage 1 -->
            <div class="bg-white p-6 rounded-lg border border-gray-200 transition-colors">
                <div class="w-12 h-12 rounded-md bg-red-50 text-yogya-red flex items-center justify-center text-xl mb-4">
                    <i class="fa-solid fa-location-dot"></i>
                </div>
                <h3 class="font-bold text-base text-gray-900 mb-2">Lokasi Paling Strategis</h3>
                <p class="text-xs text-gray-600 leading-relaxed">
                    Terletak tepat di Jl. Kertabumi No. 43, pusat denyut aktivitas Kota Karawang dengan akses transportasi dan parkir yang nyaman.
                </p>
            </div>

            <!-- Advantage 2 -->
            <div class="bg-white p-6 rounded-lg border border-gray-200 transition-colors">
                <div class="w-12 h-12 rounded-md bg-green-50 text-yogya-green flex items-center justify-center text-xl mb-4">
                    <i class="fa-solid fa-users"></i>
                </div>
                <h3 class="font-bold text-base text-gray-900 mb-2">Traffic Pengunjung Ramai</h3>
                <p class="text-xs text-gray-600 leading-relaxed">
                    Target audiens keluarga, generasi muda, dan komunitas loyal yang berbelanja dan berekreasi setiap hari di Yogya Grand Karawang.
                </p>
            </div>

            <!-- Advantage 3 -->
            <div class="bg-white p-6 rounded-lg border border-gray-200 transition-colors">
                <div class="w-12 h-12 rounded-md bg-gray-100 text-gray-700 flex items-center justify-center text-xl mb-4">
                    <i class="fa-solid fa-bullhorn"></i>
                </div>
                <h3 class="font-bold text-base text-gray-900 mb-2">Dukungan Publikasi Resmi</h3>
                <p class="text-xs text-gray-600 leading-relaxed">
                    Event Anda dapat dipromosikan melalui katalog digital portal event, media sosial, poster toko, dan siaran audio in-store.
                </p>
            </div>

            <!-- Advantage 4 -->
            <div class="bg-white p-6 rounded-lg border border-gray-200 transition-colors">
                <div class="w-12 h-12 rounded-md bg-orange-50 text-orange-600 flex items-center justify-center text-xl mb-4">
                    <i class="fa-solid fa-toolbox"></i>
                </div>
                <h3 class="font-bold text-base text-gray-900 mb-2">Fasilitas Venue Lengkap</h3>
                <p class="text-xs text-gray-600 leading-relaxed">
                    Pilihan area indoor & outdoor, panggung, kelistrikan berdaya tinggi, sound system, meja-kursi, serta tim operasional berpengalaman.
                </p>
            </div>
        </div>
    </section>

    <!-- VENUE OPTIONS SECTION -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white border border-gray-200 rounded-lg p-6 sm:p-10">
            <div class="max-w-xl mb-8">
                <div class="inline-flex items-center gap-1.5 bg-red-50 text-yogya-red border border-red-200 text-[10px] font-bold px-2.5 py-0.5 rounded-md mb-2">
                    <i class="fa-solid fa-building"></i> Pilihan Venue Acara
                </div>
                <h2 class="text-2xl sm:text-3xl font-bold">Area Eksklusif Yogya Grand Karawang</h2>
                <p class="text-xs sm:text-sm text-gray-600 mt-2">Sesuaikan area kegiatan dengan skala dan konsep acara yang ingin Anda selenggarakan.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Venue 1 -->
                <div class="bg-white rounded-lg p-6 border border-gray-200 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-bold text-yogya-red ">Area Indoor</span>
                            <span class="text-[11px] bg-gray-100 text-gray-800 px-2 py-0.5 rounded-md font-mono font-bold">Kapasitas ~300</span>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Atrium Utama Lantai 1</h3>
                        <p class="text-xs text-gray-600 leading-relaxed mb-4">
                            Pusat keramaian utama berpendingin ruangan (AC), sangat ideal untuk lomba anak, exhibition, dance cover, fashion show, dan music performance.
                        </p>
                    </div>
                    <ul class="text-[11px] text-gray-600 space-y-1.5 border-t border-gray-200 pt-3">
                        <li class="flex items-center gap-2"><i class="fa-solid fa-check text-yogya-green"></i> Akses langsung pintu masuk utama</li>
                        <li class="flex items-center gap-2"><i class="fa-solid fa-check text-yogya-green"></i> Daya listrik panggung fleksibel</li>
                    </ul>
                </div>

                <!-- Venue 2 -->
                <div class="bg-white rounded-lg p-6 border border-gray-200 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-bold text-yogya-green ">Area Outdoor</span>
                            <span class="text-[11px] bg-gray-100 text-gray-800 px-2 py-0.5 rounded-md font-mono font-bold">Kapasitas ~1.500</span>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Area Parkir & Plaza Terbuka</h3>
                        <p class="text-xs text-gray-600 leading-relaxed mb-4">
                            Lahan terbuka yang luas, sempurna untuk senam sehat massal, fun walk, festival otomotif, panggung musik outdoor, dan bazaar tenda.
                        </p>
                    </div>
                    <ul class="text-[11px] text-gray-600 space-y-1.5 border-t border-gray-200 pt-3">
                        <li class="flex items-center gap-2"><i class="fa-solid fa-check text-yogya-green"></i> Ruang gerak bebas & sirkulasi udara lega</li>
                        <li class="flex items-center gap-2"><i class="fa-solid fa-check text-yogya-green"></i> Akses keluar-masuk kendaraan mudah</li>
                    </ul>
                </div>

                <!-- Venue 3 -->
                <div class="bg-white rounded-lg p-6 border border-gray-200 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-bold text-yogya-orange ">Food & Lifestyle</span>
                            <span class="text-[11px] bg-gray-100 text-gray-800 px-2 py-0.5 rounded-md font-mono font-bold">Kapasitas ~150</span>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">FoodLife Lantai 3</h3>
                        <p class="text-xs text-gray-600 leading-relaxed mb-4">
                            Suasana hangat kuliner dan lifestyle, cocok untuk masterclass chef, cooking demo, community gathering santai, acoustic, dan workshop kreatif.
                        </p>
                    </div>
                    <ul class="text-[11px] text-gray-600 space-y-1.5 border-t border-gray-200 pt-3">
                        <li class="flex items-center gap-2"><i class="fa-solid fa-check text-yogya-green"></i> Dekat aneka tenant kuliner lezat</li>
                        <li class="flex items-center gap-2"><i class="fa-solid fa-check text-yogya-green"></i> Fasilitas meja & kursi santai lengkap</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- PROPOSAL SUBMISSION FORM -->
    <section id="form-kerjasama" class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 scroll-mt-24">
        <div class="bg-white rounded-lg border border-gray-200 p-6 sm:p-10">

            <div class="text-center max-w-xl mx-auto mb-8">
                <div class="inline-flex items-center gap-1.5 bg-red-50 text-yogya-red px-3.5 py-1 rounded-md text-xs font-bold mb-2">
                    <i class="fa-solid fa-paper-plane"></i> Formulir Pengajuan
                </div>
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-900">Formulir Rencana Kerjasama Event</h2>
                <p class="text-xs sm:text-sm text-gray-500 mt-1">
                    Silakan lengkapi data kegiatan Anda di bawah ini. Tim manajemen event kami akan meninjau dan menghubungi Anda maksimal 1-2 hari kerja.
                </p>
            </div>

            @if(session('success'))
                <div class="mb-8 p-5 bg-green-50 border-2 border-green-200 rounded-lg flex items-start gap-4">
                    <div class="w-10 h-10 rounded-md bg-yogya-green text-white flex items-center justify-center flex-shrink-0 text-xl">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-base text-yogya-green">Pengajuan Berhasil Terkirim!</h4>
                        <p class="text-xs text-gray-700 mt-1 leading-relaxed">{{ session('success') }}</p>
                        <div class="mt-3 flex items-center gap-2">
                            <a href="https://wa.me/6281298765432" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-bold text-yogya-green bg-white border border-green-300 px-3 py-1.5 rounded-lg hover:bg-green-100 transition-colors">
                                <i class="fa-brands fa-whatsapp"></i> Chat WhatsApp Kami Langsung
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            <form id="partnership-form" action="{{ route('partnerships.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Section 1: Data Penyelenggara / Instansi -->
                <div class="bg-gray-50 p-5 rounded-lg border border-gray-200 space-y-4">
                    <div class="text-xs font-bold text-gray-700 flex items-center gap-2">
                        <span class="w-5 h-5 rounded-md bg-yogya-red text-white flex items-center justify-center text-[10px]">1</span>
                        <span>Informasi Komunitas / Instansi / Penyelenggara</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Nama Instansi / Komunitas / Brand <span class="text-yogya-red">*</span></label>
                            <input type="text" name="institution_name" required value="{{ old('institution_name') }}"
                                   placeholder="Contoh: Sanggar Tari Karawang / Brand XYZ"
                                   class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-yogya-red @error('institution_name') border-yogya-red @enderror">
                            @error('institution_name')
                                <p class="text-yogya-red text-[11px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Nama Penanggung Jawab (PIC) <span class="text-yogya-red">*</span></label>
                            <input type="text" name="contact_person" required value="{{ old('contact_person') }}"
                                   placeholder="Nama lengkap Anda"
                                   class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-yogya-red @error('contact_person') border-yogya-red @enderror">
                            @error('contact_person')
                                <p class="text-yogya-red text-[11px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Nomor WhatsApp Aktif <span class="text-yogya-red">*</span></label>
                            <input type="tel" name="phone" required value="{{ old('phone') }}"
                                   placeholder="Contoh: 081234567890"
                                   class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-yogya-red @error('phone') border-yogya-red @enderror">
                            <span class="text-[10px] text-gray-400">Tim kami akan mengonfirmasi detail via WhatsApp ini</span>
                            @error('phone')
                                <p class="text-yogya-red text-[11px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Alamat Email (Opsional)</label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                   placeholder="email@komunitas.com"
                                   class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-yogya-red @error('email') border-yogya-red @enderror">
                            @error('email')
                                <p class="text-yogya-red text-[11px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Section 2: Detail Rencana Event -->
                <div class="bg-gray-50 p-5 rounded-lg border border-gray-200 space-y-4">
                    <div class="text-xs font-bold text-gray-700 flex items-center gap-2">
                        <span class="w-5 h-5 rounded-md bg-yogya-red text-white flex items-center justify-center text-[10px]">2</span>
                        <span>Detail Rencana Kegiatan Event</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-gray-700 mb-1">Nama / Judul Acara <span class="text-yogya-red">*</span></label>
                            <input type="text" name="event_title" required value="{{ old('event_title') }}"
                                   placeholder="Contoh: Karawang Young Creative Fest 2026"
                                   class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-yogya-red @error('event_title') border-yogya-red @enderror">
                            @error('event_title')
                                <p class="text-yogya-red text-[11px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Kategori Event <span class="text-yogya-red">*</span></label>
                            <select name="category" required class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-yogya-red">
                                <option value="LOMBA" {{ old('category') === 'LOMBA' ? 'selected' : '' }}>Lomba & Kompetisi (Anak / Remaja)</option>
                                <option value="KOMUNITAS" {{ old('category', 'KOMUNITAS') === 'KOMUNITAS' ? 'selected' : '' }}>Komunitas & Seni Budaya</option>
                                <option value="MUSIK_DANCE" {{ old('category') === 'MUSIK_DANCE' ? 'selected' : '' }}>Musik, Akustik & Dance Cover</option>
                                <option value="OLAHRAGA" {{ old('category') === 'OLAHRAGA' ? 'selected' : '' }}>Olahraga Sehat & Senam Zumba</option>
                                <option value="KULINER" {{ old('category') === 'KULINER' ? 'selected' : '' }}>Kuliner & Food Demonstration</option>
                                <option value="BAZAAR_EXPO" {{ old('category') === 'BAZAAR_EXPO' ? 'selected' : '' }}>Bazaar, Exhibition & Pameran</option>
                                <option value="WORKSHOP" {{ old('category') === 'WORKSHOP' ? 'selected' : '' }}>Workshop & Edukasi</option>
                                <option value="LAINNYA" {{ old('category') === 'LAINNYA' ? 'selected' : '' }}>Kategori Lainnya</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Pilihan Area Venue <span class="text-yogya-red">*</span></label>
                            <select name="preferred_location" required class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-yogya-red">
                                <option value="Atrium Utama Lantai 1" {{ old('preferred_location') === 'Atrium Utama Lantai 1' ? 'selected' : '' }}>Atrium Utama Lantai 1 (Indoor AC)</option>
                                <option value="Area Parkir / Outdoor" {{ old('preferred_location') === 'Area Parkir / Outdoor' ? 'selected' : '' }}>Area Parkir & Plaza Terbuka (Outdoor)</option>
                                <option value="FoodLife Lantai 3" {{ old('preferred_location') === 'FoodLife Lantai 3' ? 'selected' : '' }}>FoodLife Lantai 3 (Kuliner & Gathering)</option>
                                <option value="Fleksibel / Sesuai Saran Tim Event" {{ old('preferred_location') === 'Fleksibel / Sesuai Saran Tim Event' ? 'selected' : '' }}>Fleksibel / Rekomendasi Tim Yogya</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Rencana Tanggal Pelaksanaan</label>
                            <input type="date" name="estimated_date" value="{{ old('estimated_date') }}"
                                   class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-yogya-red">
                            <span class="text-[10px] text-gray-400">Kosongkan jika jadwal masih tentatif</span>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Estimasi Jumlah Peserta / Pengunjung</label>
                            <select name="estimated_participants" class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-yogya-red">
                                <option value="Kurang dari 50 Orang" {{ old('estimated_participants') === 'Kurang dari 50 Orang' ? 'selected' : '' }}>Kurang dari 50 Orang</option>
                                <option value="50 - 150 Orang" {{ old('estimated_participants', '50 - 150 Orang') === '50 - 150 Orang' ? 'selected' : '' }}>50 - 150 Orang</option>
                                <option value="150 - 300 Orang" {{ old('estimated_participants') === '150 - 300 Orang' ? 'selected' : '' }}>150 - 300 Orang</option>
                                <option value="300 - 500 Orang" {{ old('estimated_participants') === '300 - 500 Orang' ? 'selected' : '' }}>300 - 500 Orang</option>
                                <option value="Lebih dari 500 Orang" {{ old('estimated_participants') === 'Lebih dari 500 Orang' ? 'selected' : '' }}>Lebih dari 500 Orang (Skala Besar)</option>
                            </select>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-gray-700 mb-2">Kebutuhan Fasilitas yang Diharapkan (Bisa Pilih Lebih dari Satu)</label>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 text-xs text-gray-700">
                                @php
                                    $facilities = [
                                        'Panggung Acara',
                                        'Sound System & Mic',
                                        'Kelistrikan Daya Tinggi',
                                        'Kursi Peserta / Undangan',
                                        'Meja Juri / Registrasi',
                                        'Ruang Transit / Ganti',
                                        'Publikasi Audio Toko',
                                        'Bantuan Panitia Yogya'
                                    ];
                                @endphp
                                @foreach($facilities as $f)
                                    <label class="flex items-center gap-2 p-2 bg-white rounded-lg border border-gray-200 cursor-pointer hover:border-yogya-red">
                                        <input type="checkbox" name="facility_needs[]" value="{{ $f }}"
                                               {{ is_array(old('facility_needs')) && in_array($f, old('facility_needs')) ? 'checked' : '' }}
                                               class="rounded text-yogya-red focus:ring-yogya-red">
                                        <span>{{ $f }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-gray-700 mb-1">Deskripsi Konsep Acara & Bentuk Kerjasama <span class="text-yogya-red">*</span></label>
                            <textarea name="description" rows="4" required placeholder="Jelaskan secara ringkas maksud acara, target peserta, susunan kegiatan, dan bentuk kerjasama yang diharapkan dari Yogya Grand Karawang..."
                                      class="w-full px-3.5 py-2.5 bg-white border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-yogya-red @error('description') border-yogya-red @enderror">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="text-yogya-red text-[11px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-gray-700 mb-1">Unggah Dokumen Proposal / Rundown (Opsional)</label>
                            <input type="file" name="proposal_file" accept=".pdf,.doc,.docx,.ppt,.pptx"
                                   class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md text-xs text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-red-50 file:text-yogya-red hover:file:bg-red-100 cursor-pointer">
                            <span class="text-[10px] text-gray-400">Menerima format PDF, Word (DOC/DOCX), atau PPT (Maks. 10 MB)</span>
                            @error('proposal_file')
                                <p class="text-yogya-red text-[11px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Action Button -->
                <div class="pt-2">
                    <button type="button" onclick="confirmSubmitPartnership()"
                            class="w-full bg-yogya-red hover:bg-yogya-reddark text-white py-3.5 px-6 rounded-md font-bold text-sm transition-colors flex items-center justify-center gap-2 ">
                        <i class="fa-solid fa-paper-plane"></i> Kirim Pengajuan Proposal Kerjasama
                    </button>
                    <p class="text-center text-[11px] text-gray-400 mt-2">
                        Dengan mengirimkan formulir ini, Anda menyetujui tim Yogya Grand Karawang untuk menghubungi Anda via WhatsApp atau Telepon.
                    </p>
                </div>

            </form>
        </div>
    </section>

</div>

<!-- Confirmation Modal using our standard UI -->
<div id="confirm-partnership-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50">
    <div class="bg-white rounded-lg max-w-md w-full p-6 sm:p-7 border border-gray-200 text-center ">
        <div class="w-16 h-16 rounded-md bg-red-50 text-yogya-red flex items-center justify-center mx-auto mb-4 text-2xl ">
            <i class="fa-solid fa-handshake"></i>
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">Kirim Pengajuan Kerjasama?</h3>
        <p class="text-xs text-gray-600 mb-6 leading-relaxed">
            Pastikan data instansi, nomor WhatsApp, dan konsep event Anda sudah sesuai agar tim manajemen event Yogya Grand Karawang dapat menindaklanjuti dengan cepat.
        </p>

        <div class="grid grid-cols-2 gap-3">
            <button type="button" onclick="closeConfirmModal()"
                    class="w-full py-2.5 px-4 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-md transition-colors">
                Periksa Lagi
            </button>
            <button type="button" onclick="doSubmitPartnership()"
                    class="w-full py-2.5 px-4 bg-yogya-red hover:bg-yogya-reddark text-white font-bold text-xs rounded-md transition-colors">
                Ya, Kirim Sekarang
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function confirmSubmitPartnership() {
        const form = document.getElementById('partnership-form');
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }
        document.getElementById('confirm-partnership-modal').classList.remove('hidden');
    }

    function closeConfirmModal() {
        document.getElementById('confirm-partnership-modal').classList.add('hidden');
    }

    function doSubmitPartnership() {
        closeConfirmModal();
        const form = document.getElementById('partnership-form');
        form.submit();
    }
</script>
@endpush
@endsection
