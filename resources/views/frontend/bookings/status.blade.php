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

    @keyframes pulseRing {
        0% { transform: scale(0.95); opacity: 1; }
        100% { transform: scale(1.4); opacity: 0; }
    }
    .pulse-ring::before {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: 9999px;
        border: 3px solid currentColor;
        animation: pulseRing 1.8s cubic-bezier(0.215, 0.61, 0.355, 1) infinite;
    }
</style>

<div class="bg-[#f9f9f9] min-h-screen py-10 font-body">
    <div class="max-w-[720px] mx-auto px-6">

        {{-- Header --}}
        <div class="text-center mb-8">
            <h1 class="font-headline font-bold text-3xl md:text-4xl text-on-surface">Status Reservasi Anda</h1>
            <p class="text-sm text-outline mt-2">Pantau progress pemesanan tour guide Anda di halaman ini.</p>
        </div>

        {{-- Card Status Utama --}}
        <div class="bg-white rounded-2xl shadow-sm border border-outline-variant/40 overflow-hidden">

            {{-- Banner Status --}}
            @php
                $statusColor = [
                    'Pending'   => ['bg' => 'bg-amber-50',  'border' => 'border-amber-200', 'text' => 'text-amber-700',  'icon' => 'schedule',  'label' => 'Menunggu Konfirmasi'],
                    'Confirmed' => ['bg' => 'bg-emerald-50','border' => 'border-emerald-200','text' => 'text-emerald-700','icon' => 'check_circle','label' => 'Booking Dikonfirmasi'],
                    'Cancelled' => ['bg' => 'bg-red-50',    'border' => 'border-red-200',    'text' => 'text-red-700',    'icon' => 'cancel',      'label' => 'Booking Dibatalkan'],
                ];
                $s = $statusColor[$booking->status] ?? $statusColor['Pending'];
            @endphp

            <div class="{{ $s['bg'] }} border-b {{ $s['border'] }} p-6 flex items-center gap-4">
                <div class="relative {{ $s['text'] }} {{ $booking->status == 'Pending' ? 'pulse-ring' : '' }}">
                    <span class="material-symbols-outlined text-4xl">{{ $s['icon'] }}</span>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider {{ $s['text'] }}/80">Status Saat Ini</p>
                    <h2 class="text-xl font-headline font-bold {{ $s['text'] }} mt-0.5">{{ $s['label'] }}</h2>
                </div>
            </div>

            {{-- Detail Booking --}}
            <div class="p-6 md:p-8 space-y-6">

                {{-- Info Tour Guide (DIPERBAIKI) --}}
                @php
                    $tourGuideName = $booking->tourGuide->name ?? 'Tour Guide';
                    $tourGuideImage = $booking->tourGuide->image ?? null;
                    $avatarUrl = 'https://ui-avatars.com/api/?name=' . urlencode($tourGuideName) . '&background=0d631b&color=fff';
                @endphp

                <div class="flex items-center gap-4 p-4 bg-surface rounded-xl border border-outline-variant/40">
                    <div class="w-16 h-16 rounded-full overflow-hidden border-2 border-primary/30 flex-shrink-0 bg-white">
                        @if($tourGuideImage && file_exists(public_path('storage/' . $tourGuideImage)))
                            <img src="{{ asset('storage/' . $tourGuideImage) }}" 
                                 alt="{{ $tourGuideName }}" 
                                 class="w-full h-full object-cover"
                                 onerror="this.onerror=null; this.src='{{ $avatarUrl }}';">
                        @else
                            <img src="{{ $avatarUrl }}" 
                                 alt="{{ $tourGuideName }}" 
                                 class="w-full h-full object-cover">
                        @endif
                    </div>
                    <div class="flex-1">
                        <p class="text-xs text-outline font-semibold uppercase tracking-wider">Pemandu Wisata</p>
                        <p class="text-lg font-headline font-bold text-on-surface">{{ $tourGuideName }}</p>
                        <p class="text-xs text-outline-variant">ID Booking: <span class="font-mono font-bold text-on-surface">#{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</span></p>
                    </div>
                </div>

                {{-- Grid Detail --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div class="p-4 bg-surface rounded-xl border border-outline-variant/30">
                        <p class="text-[11px] font-bold uppercase text-outline tracking-wider">Nama Pemesan</p>
                        <p class="font-semibold text-on-surface mt-1">{{ $booking->customer_name }}</p>
                    </div>
                    <div class="p-4 bg-surface rounded-xl border border-outline-variant/30">
                        <p class="text-[11px] font-bold uppercase text-outline tracking-wider">Destinasi</p>
                        <p class="font-semibold text-on-surface mt-1">{{ $booking->destination_name }}</p>
                    </div>
                    <div class="p-4 bg-surface rounded-xl border border-outline-variant/30">
                        <p class="text-[11px] font-bold uppercase text-outline tracking-wider">Periode Tour</p>
                        <p class="font-semibold text-on-surface mt-1">
                            {{ date('d M Y', strtotime($booking->start_date)) }} – {{ date('d M Y', strtotime($booking->end_date)) }}
                        </p>
                        <p class="text-xs text-outline-variant mt-0.5">{{ $booking->total_days }} Hari</p>
                    </div>
                    <div class="p-4 bg-surface rounded-xl border border-outline-variant/30">
                        <p class="text-[11px] font-bold uppercase text-outline tracking-wider">Peserta & Penjemputan</p>
                        <p class="font-semibold text-on-surface mt-1">👥 {{ $booking->total_participants }} Orang</p>
                        <p class="text-xs text-outline-variant mt-0.5">📍 {{ $booking->pickup_location }}</p>
                    </div>
                </div>

                {{-- Total Biaya --}}
                <div class="bg-gradient-to-br from-primary/5 to-primary-container/10 border border-primary/20 rounded-xl p-5 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-outline">Total Pembayaran</p>
                        <p class="text-xs text-outline-variant mt-0.5">Metode: {{ $booking->payment_method }}</p>
                    </div>
                    <p class="text-2xl md:text-3xl font-headline font-bold text-primary">
                        Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                    </p>
                </div>

                {{-- Instruksi Pembayaran --}}
                @if($booking->status === 'Pending')
                    <div class="bg-amber-50 border-l-4 border-amber-400 rounded-r-xl p-5 space-y-3">
                        <div class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-amber-600 text-xl">info</span>
                            <h3 class="font-bold text-amber-900 text-sm">Langkah Selanjutnya:</h3>
                        </div>
                        <ol class="list-decimal list-inside text-sm text-amber-900/90 space-y-1.5 pl-1">
                            <li>Silakan lakukan pembayaran sebesar <strong>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong>.</li>
                            <li>Setelah transfer, <strong>kirim bukti pembayaran</strong> ke Tour Guide melalui WhatsApp.</li>
                            <li>Tour Guide akan <strong>memverifikasi secara manual</strong> dan mengkonfirmasi booking Anda.</li>
                        </ol>
                    </div>

                    {{-- Tombol Kirim Bukti via WA --}}
                    @if($booking->tourGuide && $booking->tourGuide->phone)
                        @php
                            $waNumber = preg_replace('/[^0-9]/', '', $booking->tourGuide->phone);
                            $waMessage = urlencode(
                                "Halo " . $booking->tourGuide->name . ",\n\n" .
                                "Saya ingin mengirim bukti pembayaran untuk booking:\n" .
                                "🎫 ID: #" . str_pad($booking->id, 5, '0', STR_PAD_LEFT) . "\n" .
                                "👤 Nama: " . $booking->customer_name . "\n" .
                                "🗺️ Destinasi: " . $booking->destination_name . "\n" .
                                "💰 Total: Rp " . number_format($booking->total_price, 0, ',', '.') . "\n\n" .
                                "Berikut saya lampirkan bukti transfer. Mohon konfirmasinya ya. Terima kasih!"
                            );
                        @endphp
                        <a href="https://wa.me/{{ $waNumber }}?text={{ $waMessage }}" 
                           target="_blank"
                           class="w-full flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-4 rounded-xl text-sm shadow-md transition-all active:scale-[0.98]">
                            <span class="material-symbols-outlined text-xl">send</span>
                            Kirim Bukti Pembayaran via WhatsApp
                        </a>
                    @endif
                @elseif($booking->status === 'Confirmed')
                    <div class="bg-emerald-50 border-l-4 border-emerald-500 rounded-r-xl p-5 flex items-start gap-3">
                        <span class="material-symbols-outlined text-emerald-600 text-2xl">check_circle</span>
                        <div>
                            <h3 class="font-bold text-emerald-900 text-sm">Booking Anda Sudah Dikonfirmasi!</h3>
                            <p class="text-xs text-emerald-800/80 mt-1">Tour Guide akan menghubungi Anda sebelum tanggal keberangkatan. Selamat berwisata! 🎉</p>
                        </div>
                    </div>
                @elseif($booking->status === 'Cancelled')
                    <div class="bg-red-50 border-l-4 border-red-500 rounded-r-xl p-5 flex items-start gap-3">
                        <span class="material-symbols-outlined text-red-600 text-2xl">cancel</span>
                        <div>
                            <h3 class="font-bold text-red-900 text-sm">Booking Dibatalkan</h3>
                            <p class="text-xs text-red-800/80 mt-1">Mohon maaf, reservasi Anda dibatalkan. Silakan hubungi Tour Guide untuk informasi lebih lanjut.</p>
                        </div>
                    </div>
                @endif

                {{-- Tombol Aksi --}}
                <div class="pt-4 border-t border-outline-variant/30 flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('home') }}" 
                       class="flex-1 text-center bg-surface hover:bg-outline-variant/30 text-on-surface font-semibold py-3 rounded-xl text-sm transition-all border border-outline-variant/40">
                        ← Kembali ke Beranda
                    </a>
                    
                    @endif
                </div>
            </div>
        </div>

        {{-- Catatan Kecil --}}
        <p class="text-center text-xs text-outline mt-6 px-4">
            💡 <strong>Tips:</strong> Simpan halaman ini (bookmark) agar Anda bisa mengecek status booking kapan saja.
        </p>
    </div>
</div>
@endsection