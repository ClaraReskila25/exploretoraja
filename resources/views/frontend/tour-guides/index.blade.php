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
    <div class="max-w-[1140px] mx-auto px-6">
        
        <div class="text-center max-w-2xl mx-auto mb-12">
            <h1 class="font-headline font-bold text-4xl text-on-surface leading-tight">Pemandu Wisata Profesional</h1>
            <p class="text-sm text-outline mt-3">Jelajahi keindahan budaya dan alam bersama Tour Guide lokal berpengalaman yang siap memberikan cerita terbaik di setiap sudut destinasi.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @if(isset($tourGuides) && $tourGuides->count() > 0)
                @foreach($tourGuides as $guide)
                    <div class="bg-white rounded-2xl border border-outline-variant/50 shadow-sm overflow-hidden flex flex-col justify-between transition-all hover:shadow-md duration-200 p-6 text-center">
                        
                        <div>
                            <div class="w-28 h-28 rounded-full mx-auto p-1 border-2 border-primary/20 overflow-hidden bg-surface">
                                <img src="{{ asset('storage/' . $guide->image) }}" alt="{{ $guide->name }}" class="w-full h-full object-cover rounded-full">
                            </div>
                            
                            <h3 class="font-headline font-bold text-xl text-on-surface mt-4">{{ $guide->name }}</h3>
                            <p class="text-xs text-outline font-medium mt-1">{{ $guide->age }} Tahun &bull; {{ $guide->gender }}</p>
                            
                            <div class="flex flex-wrap justify-center gap-2 mt-4">
                                <span class="bg-surface text-on-surface-variant text-[11px] font-medium px-3 py-1 rounded-full border border-outline-variant/40 flex items-center gap-1">
                                    📍 {{ $guide->origin }}
                                </span>
                                <span class="bg-surface text-on-surface-variant text-[11px] font-medium px-3 py-1 rounded-full border border-outline-variant/40 flex items-center gap-1">
                                    🗣️ {{ Str::limit($guide->languages, 20) }}
                                </span>
                            </div>
                        </div>

                        <div class="mt-6 pt-5 border-t border-outline-variant/30">
                            <div class="mb-4">
                                <p class="text-[10px] uppercase font-bold tracking-wider text-outline">TARIF JASA PEMANDU</p>
                                <p class="text-xl font-bold text-primary mt-0.5">
                                    Rp {{ number_format($guide->price_per_day, 0, ',', '.') }} <span class="text-xs text-outline font-normal">/ Hari</span>
                                </p>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <a href="{{ route('tourGuides.show', $guide->id) }}" class="inline-flex items-center justify-center font-semibold border border-outline-variant hover:bg-surface text-on-surface text-xs py-3 rounded-xl transition-all">
                                    Lihat Profil
                                </a>
                                <a href="{{ route('tourGuides.book', $guide->id) }}" class="inline-flex items-center justify-center font-semibold bg-primary hover:bg-primary-container text-white text-xs py-3 rounded-xl transition-all shadow-sm">
                                    📦 Booking Now
                                </a>
                            </div>
                        </div>

                    </div>
                @endforeach
            @else
                <div class="col-span-full bg-white text-center p-12 rounded-2xl border border-outline-variant/40 shadow-sm">
                    <p class="text-sm font-semibold text-outline">Belum ada data Tour Guide yang terdaftar.</p>
                </div>
            @endif
        </div>

    </div>
</div>
@endsection