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

<div class="bg-surface min-h-screen py-10 font-body">
    <div class="max-w-[1000px] mx-auto px-6">
        
        <nav class="flex items-center gap-2 text-xs text-outline mb-6">
            <a class="hover:text-primary transition-colors" href="{{ route('home') }}">Home</a>
            <span class="material-symbols-outlined text-[12px]">chevron_right</span>
            <a class="hover:text-primary transition-colors" href="{{ route('destinations.index') }}">Destinations</a>
            <span class="material-symbols-outlined text-[12px]">chevron_right</span>
            <span class="text-primary font-bold truncate">{{ $destination->name }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
            
            <div class="lg:col-span-2 space-y-6">
                <div class="rounded-2xl overflow-hidden shadow-sm border border-outline-variant bg-surface-container-low aspect-[16/10]">
                    <img src="{{ asset('storage/' . $destination->image) }}" alt="{{ $destination->name }}" class="w-full h-full object-cover">
                </div>

                <div class="bg-surface-container-lowest p-8 rounded-2xl border border-outline-variant/50 shadow-sm space-y-5">
                    <div class="flex items-center gap-2">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-primary/10 text-primary border border-primary/20">
                            {{ $destination->category->name }}
                        </span>
                        <div class="flex items-center gap-1 text-xs text-outline font-mono">
                            <span class="material-symbols-outlined text-[14px]">location_on</span>
                            {{ $destination->location }}
                        </div>
                    </div>
                    
                    <h1 class="font-headline text-3xl md:text-4xl font-bold text-on-surface leading-tight">
                        {{ $destination->name }}
                    </h1>
                    
                    <hr class="border-outline-variant/30">
                    
                    <!-- PERBAIKAN: Langsung render HTML menggunakan {!! !!} tanpa e() -->
                    <div class="text-on-surface-variant text-sm leading-relaxed space-y-4 font-normal">
                        {!! $destination->description !!}
                    </div>
                </div>
            </div>

            <div class="space-y-6 lg:sticky lg:top-6">
                <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant shadow-sm space-y-5">
                    <div>
                        <p class="text-[11px] uppercase font-bold tracking-wider text-outline">Harga Tiket Masuk</p>
                        <p class="text-3xl font-bold text-primary mt-1">
                            Rp {{ number_format($destination->ticket_price, 0, ',', '.') }}
                            <span class="text-xs text-outline font-normal">/ orang</span>
                        </p>
                    </div>

                    <div class="bg-surface-container-low p-4 rounded-xl text-xs text-on-surface-variant space-y-3">
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[18px] text-primary">confirmation_number</span>
                            <span>E-Tiket Instan & Validasi Cepat</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[18px] text-primary">gpp_good</span>
                            <span>Aman & Terverifikasi Pengelola</span>
                        </div>
                    </div>

                    <a href="{{ route('tourGuides.index') }}" class="block w-full text-center bg-primary hover:bg-primary-container text-white font-semibold py-3.5 rounded-xl transition-all text-sm shadow-md shadow-primary/10">
                        Pesan Bersama Tour Guide
                    </a>
                </div>
            </div>
            
        </div>
    </div>
</div>
@endsection