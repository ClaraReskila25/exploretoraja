@extends('layouts.app_admin')

@section('content')
<script src="https://cdn.tailwindcss.com?plugins=forms"></script>

<div class="w-full p-8 space-y-6 min-h-screen bg-[#f9f9f9]">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-3xl font-bold text-gray-900">Daftar Pesanan Tour Guide</h2>
            <p class="text-sm text-gray-500 mt-1">Pantau dan kelola status reservasi pemandu wisata dari klien.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg text-sm shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200 text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        <th class="p-4">Informasi Klien</th>
                        <th class="p-4">Tour Guide</th>
                        <th class="p-4">Destinasi & Detail</th>
                        <th class="p-4">Durasi Kunjungan</th>
                        <th class="p-4">Pembayaran</th>
                        <th class="p-4">Total Biaya</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                    @foreach($bookings as $booking)
                    <tr class="hover:bg-gray-50/80 transition-colors">
                        {{-- 1. Informasi Klien --}}
                        <td class="p-4">
                            <div class="font-bold text-gray-900">{{ $booking->customer_name }}</div>
                            <div class="text-xs text-gray-500 mt-0.5">{{ $booking->customer_phone }}</div>
                            <div class="text-xs text-gray-400">{{ $booking->customer_email }}</div>
                        </td>
                        
                        {{-- 2. Tour Guide --}}
                        <td class="p-4 font-semibold text-green-700">
                            {{ $booking->tourGuide->name ?? 'Tour Guide Dihapus' }}
                        </td>

                        {{-- 3. Detail Destinasi, Peserta, & Penjemputan (BARU) --}}
                        <td class="p-4">
                            <div class="font-semibold text-gray-900">{{ $booking->destination_name ?? '-' }}</div>
                            <div class="text-xs text-gray-500 mt-0.5">👥 {{ $booking->participants }} Peserta</div>
                            <div class="text-xs text-gray-400">📍 Jemput: {{ $booking->pickup_location ?? '-' }}</div>
                        </td>

                        {{-- 4. Durasi Kunjungan --}}
                        <td class="p-4">
                            <div class="font-medium text-gray-900">{{ $booking->total_days }} Hari</div>
                            <div class="text-xs text-gray-500 mt-0.5">
                                {{ date('d M Y', strtotime($booking->start_date)) }} - {{ date('d M Y', strtotime($booking->end_date)) }}
                            </div>
                        </td>

                        {{-- 5. Metode Pembayaran (BARU) --}}
                        <td class="p-4">
                            <span class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded font-medium">
                                {{ $booking->payment_method ?? 'Belum Memilih' }}
                            </span>
                        </td>

                        {{-- 6. Total Biaya --}}
                        <td class="p-4 font-bold text-gray-900">
                            Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                        </td>

                        {{-- 7. Status --}}
                        <td class="p-4">
                            <span class="px-3 py-1 rounded-full text-xs font-bold inline-block
                                {{ $booking->status == 'Confirmed' ? 'bg-green-100 text-green-700' : ($booking->status == 'Cancelled' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                                {{ $booking->status }}
                            </span>
                        </td>

                        {{-- 8. Aksi --}}
                        <td class="p-4 text-center">
                            <a href="{{ route('admin.bookings.edit', $booking->id) }}" class="inline-flex items-center gap-1 bg-white border border-gray-300 text-gray-700 px-3 py-1.5 rounded-lg text-xs font-semibold hover:bg-gray-50 shadow-sm transition-all">
                                <span class="material-symbols-outlined text-[14px]">edit</span> Kelola
                            </a>
                        </td>
                    </tr>
                    @endforeach
                    
                    @if($bookings->isEmpty())
                    <tr>
                        <td colspan="8" class="p-12 text-center text-gray-400 italic bg-white">
                            Belum ada transaksi pemesanan tour guide yang masuk.
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection