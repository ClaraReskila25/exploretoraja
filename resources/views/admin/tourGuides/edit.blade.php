@extends('layouts.app_admin')

@section('content')
<!-- 1. TAMBAH CSS SUMMERNOTE -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">

<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script id="tailwind-config">
    tailwind.config = {
        theme: {
            extend: {
                "colors": {
                    "error": "#ba1a1a",
                    "surface-container-low": "#f3f3f3",
                    "secondary": "#7a5649",
                    "outline-variant": "#bfcaba",
                    "primary": "#0d631b",
                    "outline": "#707a6c",
                    "surface-container-high": "#e8e8e8",
                    "surface-container-lowest": "#ffffff",
                    "on-surface": "#1a1c1c",
                    "on-surface-variant": "#40493d",
                    "secondary-container": "#ffdbcf",
                    "on-secondary-container": "#795548",
                    "on-secondary-fixed-variant": "#603f33"
                },
                "spacing": { "margin-desktop": "32px", "gutter": "24px" },
                "fontFamily": { "body-md": ["Inter"], "headline-lg": ["Playfair Display"], "headline-md": ["Playfair Display"] }
            }
        }
    }
</script>

<div class="w-full p-margin-desktop space-y-gutter min-h-screen bg-[#f9f9f9]">
    <header class="mb-6">
        <nav class="flex items-center gap-2 text-[12px] text-outline mb-2 uppercase tracking-wider font-semibold">
            <a class="hover:text-primary transition-colors" href="{{ route('admin.tourGuides.index') }}">Tour Guides</a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <span class="text-primary font-bold">Edit Profil</span>
        </nav>
        <h2 class="font-headline-lg text-3xl font-bold text-on-surface">Edit Tour Guide</h2>
        <p class="font-body-md text-sm text-on-surface-variant mt-1">Perbarui data operasional, tarif harian, atau berkas foto profil pemandu wisata.</p>
    </header>

    <div class="grid grid-cols-12 gap-gutter">
        <!-- SEKSI FORM INPUT (KIRI) -->
        <div class="col-span-12 lg:col-span-8">
            <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant overflow-hidden">
                <form action="{{ route('admin.tourGuides.update', $tourGuide->id) }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-1">
                            <label class="text-sm font-semibold text-on-surface-variant block" for="guide_name">Nama Lengkap</label>
                            <input class="w-full px-4 py-3 rounded-lg border border-outline-variant focus:ring-primary focus:border-primary @error('name') border-error focus:ring-error @enderror" id="guide_name" name="name" type="text" value="{{ old('name', $tourGuide->name) }}" required>
                            @error('name') <p class="text-error text-xs flex items-center gap-1 mt-1"><span class="material-symbols-outlined text-[14px]">error</span>{{ $message }}</p> @enderror
                        </div>

                        <div class="space-y-1">
                            <label class="text-sm font-semibold text-on-surface-variant block" for="guide_age">Usia (Tahun)</label>
                            <input class="w-full px-4 py-3 rounded-lg border border-outline-variant focus:ring-primary focus:border-primary" id="guide_age" name="age" type="number" min="17" value="{{ old('age', $tourGuide->age) }}" required>
                            @error('age') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-1">
                            <label class="text-sm font-semibold text-on-surface-variant block" for="guide_gender">Jenis Kelamin</label>
                            <select class="w-full px-4 py-3 rounded-lg border border-outline-variant focus:ring-primary focus:border-primary bg-white" id="guide_gender" name="gender" required>
                                <option value="Laki-laki" {{ old('gender', $tourGuide->gender) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ old('gender', $tourGuide->gender) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                            @error('gender') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="space-y-1">
                            <label class="text-sm font-semibold text-on-surface-variant block" for="guide_origin">Asal Daerah</label>
                            <input class="w-full px-4 py-3 rounded-lg border border-outline-variant focus:ring-primary focus:border-primary" id="guide_origin" name="origin" type="text" value="{{ old('origin', $tourGuide->origin) }}" required>
                            @error('origin') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-1">
                            <label class="text-sm font-semibold text-on-surface-variant block" for="guide_languages">Bahasa yang Dikuasai</label>
                            <input class="w-full px-4 py-3 rounded-lg border border-outline-variant focus:ring-primary focus:border-primary" id="guide_languages" name="languages" type="text" value="{{ old('languages', $tourGuide->languages) }}" required>
                            @error('languages') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="space-y-1">
                            <label class="text-sm font-semibold text-on-surface-variant block" for="guide_phone">No. WhatsApp / Telepon</label>
                            <input class="w-full px-4 py-3 rounded-lg border border-outline-variant focus:ring-primary focus:border-primary" id="guide_phone" name="phone" type="text" value="{{ old('phone', $tourGuide->phone) }}" required>
                            @error('phone') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-1">
                            <label class="text-sm font-semibold text-on-surface-variant block" for="guide_email">Email Aktif</label>
                            <input class="w-full px-4 py-3 rounded-lg border border-outline-variant focus:ring-primary focus:border-primary" id="guide_email" name="email" type="email" value="{{ old('email', $tourGuide->email) }}" required>
                            @error('email') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="space-y-1">
                            <label class="text-sm font-semibold text-on-surface-variant block" for="guide_price">Tarif Per Hari (Rp)</label>
                            <input class="w-full px-4 py-3 rounded-lg border border-outline-variant focus:ring-primary focus:border-primary" id="guide_price" name="price_per_day" type="number" value="{{ old('price_per_day', $tourGuide->price_per_day) }}" required>
                            @error('price_per_day') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="space-y-1">
                        <label class="text-sm font-semibold text-on-surface-variant block" for="image">Ganti Foto Profil <span class="text-gray-400 font-normal text-xs">(Biarkan kosong jika tidak diubah)</span></label>
                        <input type="file" id="image" name="image" accept="image/*" class="w-full border border-outline-variant rounded-lg p-2.5 bg-white text-sm text-gray-500 file:mr-4 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-green-50 file:text-primary hover:file:bg-green-100 transition-all">
                        @error('image') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- PERUBAHAN DI SINI: Tambah class 'texteditor' -->
                    <div class="space-y-1">
                        <label class="text-sm font-semibold text-on-surface-variant block" for="guide_bio">Biodata Singkat / Pengalaman</label>
                        <textarea class="texteditor w-full px-4 py-3 rounded-lg border border-outline-variant focus:ring-primary focus:border-primary" id="guide_bio" name="bio" rows="4" required>{{ old('bio', $tourGuide->bio) }}</textarea>
                        @error('bio') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-end gap-4 pt-4 border-t border-outline-variant">
                        <a href="{{ route('admin.tourGuides.index') }}" class="px-6 py-2.5 rounded-lg border border-secondary text-secondary font-medium hover:bg-secondary/5 transition-all text-center text-sm">Batal</a>
                        <button type="submit" class="px-8 py-2.5 rounded-lg bg-primary text-white font-medium hover:bg-primary-container transition-all shadow-md text-sm">Perbarui Profil</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- SEKSI LIVE PREVIEW CARD (KANAN) -->
        <div class="col-span-12 lg:col-span-4 space-y-6">
            <div class="bg-[#ffdbcf] p-6 rounded-xl border border-secondary/20 shadow-sm">
                <div class="flex items-center gap-3 mb-3 text-[#795548] font-bold">
                    <span class="material-symbols-outlined">lightbulb</span>
                    <h3 class="text-sm uppercase tracking-wide">Tips Modifikasi</h3>
                </div>
                <p class="text-sm text-[#603f33] leading-relaxed">Perubahan data pada form sebelah kiri akan langsung memperbarui tampilan kartu di bawah ini secara real-time sebelum disimpan.</p>
            </div>

            <div class="bg-white p-6 rounded-xl border border-outline-variant shadow-sm sticky top-6">
                <h3 class="text-sm font-bold text-on-surface-variant mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">visibility</span> Live Preview Card
                </h3>
                
                <!-- Komponen Kartu Pemandu Wisata -->
                <div class="rounded-xl overflow-hidden border border-outline-variant/40 shadow-md bg-white max-w-sm mx-auto">
                    <!-- Frame Foto Utama -->
                    <div class="h-56 bg-surface-container-high relative flex items-center justify-center overflow-hidden">
                        <!-- Memuat Gambar Lama dari Storage -->
                        <img id="preview_img" alt="Preview" class="w-full h-full object-cover" src="{{ asset('storage/' . $tourGuide->image) }}"/>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                        
                        <!-- Badge Tarif di Atas Foto -->
                        <div class="absolute top-3 right-3 bg-white/95 backdrop-blur-sm shadow-sm px-3 py-1 rounded-full text-center">
                            <p class="text-[10px] text-outline font-bold uppercase tracking-wider leading-none">Tarif / Hari</p>
                            <p class="text-xs font-bold text-primary mt-0.5" id="preview_price">Rp {{ number_format($tourGuide->price_per_day, 0, ',', '.') }}</p>
                        </div>

                        <!-- Data Nama & Profil Singkat di Dalam Foto (Bawah) -->
                        <div class="absolute bottom-4 left-4 right-4 text-white">
                            <h4 class="font-headline-md text-xl font-bold leading-tight break-words" id="preview_name">{{ $tourGuide->name }}</h4>
                            <p class="text-xs text-gray-200 mt-1 flex items-center gap-1.5">
                                <span id="preview_age">{{ $tourGuide->age }}</span> Tahun &bull; <span id="preview_gender">{{ $tourGuide->gender }}</span>
                            </p>
                        </div>
                    </div>
                    
                    <!-- Informasi Tambahan di Bawah Foto -->
                    <div class="p-4 space-y-3 bg-surface-container-lowest">
                        <div class="grid grid-cols-2 gap-2 text-xs border-b border-outline-variant/30 pb-3">
                            <div>
                                <span class="text-outline block text-[10px] uppercase font-bold tracking-tight">Asal Daerah</span>
                                <span id="preview_origin" class="font-semibold text-on-surface break-words block mt-0.5">{{ $tourGuide->origin }}</span>
                            </div>
                            <div>
                                <span class="text-outline block text-[10px] uppercase font-bold tracking-tight">Bahasa</span>
                                <span id="preview_languages" class="font-semibold text-on-surface break-words block mt-0.5">{{ $tourGuide->languages }}</span>
                            </div>
                        </div>
                        <div>
                            <span class="text-outline block text-[10px] uppercase font-bold tracking-tight mb-1">Biodata / Portofolio</span>
                            <!-- PERUBAHAN: Gunakan .html() nanti di JS -->
                            <p id="preview_bio" class="text-xs text-on-surface-variant line-clamp-3 leading-relaxed italic">"{{ $tourGuide->bio }}"</p>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</div>

<!-- 2. TAMBAH SCRIPT SUMMERNOTE -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>

<!-- JAVASCRIPT REALTIME LISTENER -->
<script>
    const nameInput = document.getElementById('guide_name');
    const previewName = document.getElementById('preview_name');
    
    const ageInput = document.getElementById('guide_age');
    const previewAge = document.getElementById('preview_age');
    
    const genderSelect = document.getElementById('guide_gender');
    const previewGender = document.getElementById('preview_gender');
    
    const originInput = document.getElementById('guide_origin');
    const previewOrigin = document.getElementById('preview_origin');
    
    const langInput = document.getElementById('guide_languages');
    const previewLanguages = document.getElementById('preview_languages');
    
    const priceInput = document.getElementById('guide_price');
    const previewPrice = document.getElementById('preview_price');
    
    const imageInput = document.getElementById('image');
    const previewImg = document.getElementById('preview_img');

    // Listener Input Teks & Angka
    nameInput.addEventListener('input', (e) => previewName.textContent = e.target.value || "{{ $tourGuide->name }}");
    ageInput.addEventListener('input', (e) => previewAge.textContent = e.target.value || "{{ $tourGuide->age }}");
    originInput.addEventListener('input', (e) => previewOrigin.textContent = e.target.value || "{{ $tourGuide->origin }}");
    langInput.addEventListener('input', (e) => previewLanguages.textContent = e.target.value || "{{ $tourGuide->languages }}");
    
    // Hapus listener bioInput yang lama, ganti dengan callback Summernote di bawah

    priceInput.addEventListener('input', (e) => {
        const val = parseInt(e.target.value) || 0;
        previewPrice.textContent = "Rp " + val.toLocaleString('id-ID');
    });
    
    // Listener Dropdown Jenis Kelamin
    genderSelect.addEventListener('change', (e) => previewGender.textContent = e.target.value);

    // Listener Live Preview Upload Gambar Baru
    imageInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) { previewImg.setAttribute('src', e.target.result); }
            reader.readAsDataURL(file);
        }
    });

    // --- INISIALISASI SUMMERNOTE ---
    $(document).ready(function() {
        $('.texteditor').summernote({
            height: 300,
            placeholder: 'Tuliskan pengalaman penanganan tur atau spesialisasi destinasi...',
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ],
            callbacks: {
                onChange: function(contents, $editable) {
                    // Update Preview Card saat mengetik di Summernote
                    if(contents === '<p><br></p>' || contents === '') {
                         $('#preview_bio').html('"{{ $tourGuide->bio }}"'); // Fallback ke data lama jika kosong
                    } else {
                         $('#preview_bio').html(contents);
                    }
                }
            }
        });
    });
</script>
@endsection