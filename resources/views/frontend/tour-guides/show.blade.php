@extends('layouts.app')

@section('content')
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script id="tailwind-config">
    tailwind.config = {
        theme: {
            extend: {
                "colors": {
                    "primary": "#0d631b",
                    "primary-container": "#2e7d32",
                    "surface": "#f9f9f9",
                    "on-surface": "#1a1c1c",
                    "on-surface-variant": "#40493d",
                    "outline-variant": "#bfcaba",
                    "outline": "#707a6c",
                    "surface-container-low": "#f3f3f3",
                    "surface-container-lowest": "#ffffff"
                },
                "fontFamily": {
                    "headline": ["Playfair Display", "serif"],
                    "body": ["Inter", "sans-serif"]
                }
            }
        }
    }
</script>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap');
    .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
</style>

<div class="bg-[#f9f9f9] min-h-screen py-12 font-body">
    <!-- Lebar container dinaikkan ke max-w-6xl agar layout terlihat megah, luas, dan proporsional -->
    <div class="max-w-[1140px] mx-auto px-6">
        
        <!-- Breadcrumb Navigation: Ukuran teks disesuaikan agar lebih jelas dibaca -->
        <nav class="flex items-center gap-2 text-sm text-outline mb-8 font-medium">
            <a class="hover:text-primary transition-colors" href="{{ route('home') }}">Home</a>
            <span class="material-symbols-outlined text-[16px] text-outline/60">chevron_right</span>
            <a class="hover:text-primary transition-colors" href="{{ route('tourGuides.index') }}">Tour Guides</a>
            <span class="material-symbols-outlined text-[16px] text-outline/60">chevron_right</span>
            <span class="text-primary font-bold">{{ $tourGuide->name }}</span>
        </nav>

        <!-- Profile Card Grid Master -->
        <div class="bg-white rounded-2xl border border-outline-variant/50 shadow-sm overflow-hidden grid grid-cols-1 lg:grid-cols-12 divide-y lg:divide-y-0 lg:divide-x divide-outline-variant/30">
            
            <!-- Kiri: Foto Profil Akbar & Tarif Harian (4 Kolom) -->
            <div class="lg:col-span-4 p-8 md:p-10 flex flex-col items-center justify-between text-center bg-surface-container-low/10">
                <div class="w-full">
                    <!-- Lingkaran foto diperbesar agar wajah terlihat jelas dan profesional -->
                    <div class="w-44 h-44 rounded-full mx-auto p-1.5 border-2 border-primary overflow-hidden shadow-sm bg-white">
                        <img src="{{ asset('storage/' . $tourGuide->image) }}" alt="{{ $tourGuide->name }}" class="w-full h-full object-cover rounded-full">
                    </div>
                    
                    <!-- Nama & Informasi Dasar -->
                    <h2 class="font-headline font-bold text-3xl text-on-surface mt-6 leading-tight">{{ $tourGuide->name }}</h2>
                    <p class="text-sm text-outline font-semibold mt-2 flex items-center justify-center gap-2">
                        <span>{{ $tourGuide->gender }}</span>
                        <span class="text-outline-variant">&bull;</span>
                        <span>{{ $tourGuide->age }} Tahun</span>
                    </p>
                </div>

                <!-- Blok Tarif Harian -->
                <div class="w-full pt-8 mt-8 border-t border-outline-variant/30">
                    <p class="text-[11px] uppercase font-bold tracking-wider text-outline mb-1">Tarif Operasional Jasa</p>
                    <p class="text-3xl font-bold text-primary">
                        Rp {{ number_format($tourGuide->price_per_day, 0, ',', '.') }}
                        <span class="text-xs text-outline font-normal">/ Hari</span>
                    </p>
                </div>
            </div>

            <!-- Kanan: Kompetensi, Kontak, & Biodata Pengalaman (8 Kolom) -->
            <div class="lg:col-span-8 p-8 md:p-10 flex flex-col justify-between space-y-8">
                
                <!-- Section Atas: Grid Informasi Kompetensi & Kontak -->
                <div class="space-y-6">
                    <h3 class="font-headline font-bold text-2xl text-on-surface border-b border-outline-variant/30 pb-3">Informasi Kompetensi & Kontak</h3>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="flex gap-3.5 items-start p-4 bg-surface rounded-xl border border-outline-variant/30">
                            <span class="material-symbols-outlined text-primary text-[22px] pt-0.5">location_on</span>
                            <div>
                                <h4 class="text-xs font-bold text-outline uppercase tracking-wide">Asal Daerah</h4>
                                <p class="text-sm font-semibold text-on-surface mt-0.5">{{ $tourGuide->origin }}</p>
                            </div>
                        </div>

                        <div class="flex gap-3.5 items-start p-4 bg-surface rounded-xl border border-outline-variant/30">
                            <span class="material-symbols-outlined text-primary text-[22px] pt-0.5">chat_bubble</span>
                            <div>
                                <h4 class="text-xs font-bold text-outline uppercase tracking-wide">Bahasa Dikuasai</h4>
                                <p class="text-sm font-semibold text-on-surface mt-0.5">{{ $tourGuide->languages }}</p>
                            </div>
                        </div>

                        <div class="flex gap-3.5 items-start p-4 bg-surface rounded-xl border border-outline-variant/30">
                            <span class="material-symbols-outlined text-primary text-[22px] pt-0.5">mail</span>
                            <div>
                                <h4 class="text-xs font-bold text-outline uppercase tracking-wide">Alamat Email</h4>
                                <p class="text-sm font-semibold text-on-surface mt-0.5 break-all">{{ $tourGuide->email }}</p>
                            </div>
                        </div>

                        <div class="flex gap-3.5 items-start p-4 bg-surface rounded-xl border border-outline-variant/30">
                            <span class="material-symbols-outlined text-primary text-[22px] pt-0.5">call</span>
                            <div>
                                <h4 class="text-xs font-bold text-outline uppercase tracking-wide">Nomor Telepon</h4>
                                <p class="text-sm font-mono font-bold text-on-surface mt-0.5">{{ $tourGuide->phone }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section Tengah: Menampilkan Biodata Singkat / Pengalaman Nyata dari Database -->
                <div class="space-y-4 pt-2">
                    <h3 class="font-headline font-bold text-2xl text-on-surface border-b border-outline-variant/30 pb-3">Biodata Singkat & Pengalaman Kerja</h3>
                    <div class="p-5 bg-surface rounded-xl border border-outline-variant/30 leading-relaxed text-sm text-on-surface-variant">
                        @if(!empty($tourGuide->bio))
                            {{-- Mengubah enter baris baru dari textarea admin menjadi baris <br> agar rapi di frontend --}}
                            <div class="whitespace-pre-line font-medium">{!! e($tourGuide->bio) !!}</div>
                        @else
                            <p class="italic text-outline">Belum ada informasi biodata atau portofolio pengalaman kerja yang ditambahkan.</p>
                        @endif
                    </div>
                </div>

                <!-- Section Bawah: Tombol Aksi Mandiri (Tombol Ajukan Booking Sudah Dihapus Sesuai Request) -->
                <div class="pt-6 border-t border-outline-variant/30 w-full">
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $tourGuide->phone) }}?text=Halo%20{{ urlencode($tourGuide->name) }},%20saya%20tertarik%20untuk%20menggunakan%20jasa%20pemandu%20wisata%20Anda." 
                       target="_blank" 
                       class="w-full inline-flex items-center justify-center gap-2 font-bold bg-emerald-600 hover:bg-emerald-700 text-white text-sm py-4 rounded-xl transition-all shadow-md hover:shadow-lg active:scale-[0.99]">
                        💬 Hubungi via WhatsApp 
                    </a>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection 