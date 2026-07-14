@extends('layouts.app_admin')

@section('content')
<script src="https://cdn.tailwindcss.com?plugins=forms"></script>

<div class="w-full p-8 space-y-6 min-h-screen bg-[#f9f9f9]">
    <div>
        <nav class="flex items-center gap-2 text-xs font-semibold text-gray-500 mb-2 tracking-wider uppercase">
            <a class="hover:text-green-700 transition-colors" href="{{ route('admin.bookings.index') }}">Daftar Pesanan</a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <span class="text-green-700 font-bold">Kelola Pesanan</span>
        </nav>
        <h2 class="text-3xl font-bold text-gray-900">Detail & Update Status Pesanan</h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        {{-- Kiri: Detail Informasi Reservasi --}}
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-6">
            <h3 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-3">Informasi Reservasi</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-400 tracking-wider">Nama Pemesan</label>
                    <p class="text-sm font-semibold text-gray-800 mt-1 bg-gray-50 p-3 rounded-lg border border-gray-100">{{ $booking->customer_name }}</p>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-400 tracking-wider">Pemandu Wisata (Tour Guide)</label>
                    <p class="text-sm font-bold text-green-700 mt-1 bg-green-50/50 p-3 rounded-lg border border-green-100">{{ $booking->tourGuide->name ?? 'Tour Guide Tidak Ditemukan' }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-400 tracking-wider">No. WhatsApp / HP</label>
                    <p class="text-sm font-semibold text-gray-800 mt-1 bg-gray-50 p-3 rounded-lg border border-gray-100">{{ $booking->customer_phone }}</p>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-400 tracking-wider">Email Klien</label>
                    <p class="text-sm font-semibold text-gray-800 mt-1 bg-gray-50 p-3 rounded-lg border border-gray-100">{{ $booking->customer_email }}</p>
                </div>
            </div>

            {{-- UPDATE BARU: Destinasi, Jumlah Peserta, dan Lokasi Penjemputan --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 border-t border-gray-100 pt-6">
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-400 tracking-wider">Paket Destinasi</label>
                    <p class="text-sm font-semibold text-gray-800 mt-1 bg-gray-50 p-3 rounded-lg border border-gray-100">{{ $booking->destination_name ?? '-' }}</p>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-400 tracking-wider">Jumlah Peserta</label>
                    <p class="text-sm font-semibold text-gray-800 mt-1 bg-gray-50 p-3 rounded-lg border border-gray-100">👥 {{ $booking->participants ?? '1' }} Orang</p>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-400 tracking-wider">Lokasi Penjemputan</label>
                    <p class="text-sm font-semibold text-gray-800 mt-1 bg-gray-50 p-3 rounded-lg border border-gray-100">📍 {{ $booking->pickup_location ?? '-' }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 border-t border-gray-100 pt-6">
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-400 tracking-wider">Tanggal Mulai</label>
                    <p class="text-sm font-medium text-gray-800 mt-1">{{ date('d F Y', strtotime($booking->start_date)) }}</p>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-400 tracking-wider">Tanggal Selesai</label>
                    <p class="text-sm font-medium text-gray-800 mt-1">{{ date('d F Y', strtotime($booking->end_date)) }}</p>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-400 tracking-wider">Total Durasi</label>
                    <p class="text-sm font-bold text-gray-900 mt-1">{{ $booking->total_days }} Hari</p>
                </div>
            </div>
        </div>

        {{-- Kanan: Aksi Admin & Pembayaran --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-6">
            <h3 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-3">Aksi Admin</h3>
            
            <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 text-center space-y-2">
                <div>
                    <span class="block text-xs text-gray-400 font-bold uppercase tracking-wider mb-1">Metode Pembayaran</span>
                    <span class="text-xs bg-gray-200 text-gray-800 px-2.5 py-1 rounded-md font-bold uppercase tracking-wide">
                        {{ $booking->payment_method ?? 'Bank Transfer' }}
                    </span>
                </div>
                <div class="pt-2 border-t border-gray-200/60">
                    <span class="block text-xs text-gray-400 font-bold uppercase tracking-wider mb-1">Total Pembayaran</span>
                    <span class="text-2xl font-black text-gray-900">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                </div>
            </div>

            <form action="{{ route('admin.bookings.update', $booking->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Ubah Status Pesanan</label>
                    <select name="status" class="w-full rounded-lg border-gray-300 focus:border-green-600 focus:ring-green-600 bg-white" required>
                        <option value="Pending" {{ $booking->status == 'Pending' ? 'selected' : '' }}>⏳ Pending (Menunggu)</option>
                        <option value="Confirmed" {{ $booking->status == 'Confirmed' ? 'selected' : '' }}>✅ Confirmed (Disetujui)</option>
                        <option value="Cancelled" {{ $booking->status == 'Cancelled' ? 'selected' : '' }}>❌ Cancelled (Dibatalkan)</option>
                    </select>
                </div>

                <div class="pt-4 flex flex-col gap-2">
                    <button type="submit" class="w-full text-center px-4 py-2.5 bg-green-700 hover:bg-green-800 text-white font-semibold rounded-lg text-sm transition-colors shadow-sm">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.bookings.index') }}" class="w-full text-center px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg text-sm transition-colors">
                        Kembali ke Daftar
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection