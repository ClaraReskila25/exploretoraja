{{-- resources/views/frontend/destinations/show.blade.php --}}
@extends('layouts.app') {{-- Sesuaikan dengan nama file layout utama Anda --}}

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    
    <div class="mb-6">
        <a href="{{ url('/destinations') }}" class="inline-flex items-center text-sm font-medium text-gray-600 hover:text-red-600 transition-colors duration-200">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali ke Daftar Destinasi
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-md overflow-hidden border border-gray-100">
        <div class="relative h-96 w-full bg-gray-200">
            @if($destination->image)
                <img src="{{ asset('storage/' . $destination->image) }}" alt="{{ $destination->name }}" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex flex-col items-center justify-center text-gray-400">
                    <svg class="w-16 h-16 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 002-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <span>Belum ada foto lokasi</span>
                </div>
            @endif
        </div>

        <div class="p-6 md:p-8">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">{{ $destination->name }}</h1>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 my-6 p-4 bg-gray-50 rounded-xl border border-gray-100">
                <div class="flex items-start space-x-3">
                    <div class="text-red-500 mt-1">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <span class="block text-xs font-semibold uppercase tracking-wider text-gray-400">Lokasi / Alamat</span>
                        <p class="text-gray-700 font-medium">{{ $destination->location }}</p>
                    </div>
                </div>

                <div class="flex items-start space-x-3">
                    <div class="text-emerald-500 mt-1">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <span class="block text-xs font-semibold uppercase tracking-wider text-gray-400">Harga Tiket Masuk</span>
                        <p class="text-gray-700 font-bold">
                            @if($destination->ticket_price > 0)
                                Rp {{ number_format($destination->ticket_price, 0, ',', '.') }}
                            @else
                                <span class="text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md text-sm">Gratis</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <div class="prose max-w-none mt-6">
                <h3 class="text-xl font-semibold text-gray-800 mb-2 border-b pb-2">Deskripsi Tempat Wisata</h3>
               
                <div class="text-gray-600 leading-relaxed text-justify">
                    {!! $destination->description !!}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection