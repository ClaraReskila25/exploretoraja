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
                    "on-primary-container": "#cbffc2",
                    "secondary": "#7a5649",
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
    .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
</style>

<div class="bg-surface min-h-screen py-12 font-body">
    <div class="max-w-[1200px] mx-auto px-6">
        
        <div class="text-center max-w-2xl mx-auto mb-16 space-y-3">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-primary/10 text-primary border border-primary/20">
                🌿 Jelajah Nusantara
            </span>
            <h1 class="font-headline text-4xl md:text-5xl font-bold text-on-surface tracking-tight">
                Destinasi Wisata Pilihan
            </h1>
            <p class="text-on-surface-variant text-base">
                Temukan keajaiban alam murni, warisan situs sejarah, dan kekayaan tradisi kebudayaan unik yang memikat sanubari.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse($destinations as $destination)
                <div class="bg-surface-container-lowest rounded-2xl shadow-sm border border-outline-variant/40 overflow-hidden hover:shadow-md transition-all group flex flex-col h-full">
                    
                    <div class="relative h-52 overflow-hidden bg-surface-container-low">
                        <img src="{{ asset('storage/' . $destination->image) }}" alt="{{ $destination->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute top-4 left-4">
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-surface-container-lowest/90 backdrop-blur-sm text-primary shadow-sm">
                                {{ $destination->category->name }}
                            </span>
                        </div>
                    </div>

                    <div class="p-6 flex flex-col flex-grow space-y-3">
                        <div class="flex items-center gap-1 text-xs text-outline font-medium">
                            <span class="material-symbols-outlined text-[14px]">location_on</span>
                            <span class="truncate">{{ $destination->location }}</span>
                        </div>
                        
                        <h3 class="font-headline font-bold text-xl text-on-surface group-hover:text-primary transition-colors line-clamp-1">
                            {{ $destination->name }}
                        </h3>
                        
                        <!-- PERBAIKAN: Menggunakan strip_tags() agar tag HTML hilang pada preview card -->
                        <p class="text-on-surface-variant text-sm line-clamp-3 leading-relaxed flex-grow">
                            {{ strip_tags($destination->description ?? 'Belum ada deskripsi mendalam untuk objek wisata menakjubkan ini.') }}
                        </p>

                        <div class="flex justify-between items-center pt-4 border-t border-outline-variant/30 mt-4">
                            <div>
                                <p class="text-[10px] uppercase font-bold tracking-wider text-outline">Harga Tiket</p>
                                <p class="text-base font-bold text-primary">Rp {{ number_format($destination->ticket_price, 0, ',', '.') }}</p>
                            </div>
                            <a href="{{ route('destinations.show', $destination->id) }}" class="inline-flex items-center gap-1 text-xs font-bold bg-primary text-white px-4 py-2.5 rounded-lg hover:bg-primary-container hover:text-on-primary-container transition-all shadow-sm">
                                Lihat Detail <span class="material-symbols-outlined text-[14px]">arrow_right_alt</span>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-20 bg-surface-container-lowest rounded-2xl border border-dashed border-outline-variant/60">
                    <span class="material-symbols-outlined text-[56px] text-outline/30 mb-3 block">map</span>
                    <p class="text-outline font-medium font-headline text-lg">Belum Ada Destinasi</p>
                    <p class="text-on-surface-variant text-sm mt-1">Katalog wisata sedang dipersiapkan oleh admin.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection