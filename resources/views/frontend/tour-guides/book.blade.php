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
</style>

<div class="bg-[#f9f9f9] min-h-screen py-10 font-body">
    <div class="max-w-[600px] mx-auto px-6">
        
        <a href="{{ route('tourGuides.show', $tourGuide->id) }}" class="inline-flex items-center gap-1.5 text-xs text-outline hover:text-primary transition-colors mb-6 font-semibold">
            ← Kembali ke Profil {{ $tourGuide->name }}
        </a>

        @if($errors->any())
            <div class="mb-6 bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-xl text-sm shadow-sm">
                <p class="font-bold mb-1">⚠️ Cek kembali isian Anda:</p>
                <ul class="list-disc pl-5 space-y-0.5 text-xs">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div id="bookingPageContainer" data-price="{{ $tourGuide->price_per_day }}" class="bg-white rounded-2xl p-6 md:p-8 shadow-sm border border-outline-variant/40">
            
            <div class="mb-6 pb-4 border-b border-outline-variant/30">
                <h2 class="text-2xl font-headline font-bold text-on-surface">Formulir Reservasi</h2>
                <p class="text-xs text-outline mt-1">Mendaftarkan jadwal tugas untuk pemandu: <span class="font-bold text-primary">{{ $tourGuide->name }}</span></p>
            </div>

            <form action="{{ route('tourGuides.book.store', $tourGuide->id) }}" method="POST" class="space-y-4">
                @csrf
                
                <div>
                    <label class="block text-xs font-semibold text-on-surface-variant mb-1">Nama Lengkap Anda</label>
                    <input type="text" name="customer_name" required value="{{ old('customer_name') }}"
                           class="w-full text-sm px-3 py-2 border border-outline rounded-xl focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-surface transition-all" 
                           placeholder="Masukkan nama lengkap">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-on-surface-variant mb-1">No. WhatsApp</label>
                        <input type="tel" name="customer_phone" required value="{{ old('customer_phone') }}"
                               class="w-full text-sm px-3 py-2 border border-outline rounded-xl focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-surface transition-all" 
                               placeholder="Contoh: 081234567">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Email</label>
                        <input type="email" name="customer_email" required value="{{ old('customer_email') }}"
                               class="w-full text-sm px-3 py-2 border border-outline rounded-xl focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-surface transition-all" 
                               placeholder="nama@email.com">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-on-surface-variant mb-1">Pilih Paket Destinasi Wisata</label>
                    <select name="destination_name" required class="w-full text-sm px-3 py-2 border border-outline rounded-xl focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-surface transition-all">
                        <option value="" disabled selected>-- Pilih Destinasi --</option>
                        @if(isset($destinations) && $destinations->count() > 0)
                            @foreach($destinations as $destination)
                                <option value="{{ $destination->name }}" {{ old('destination_name') == $destination->name ? 'selected' : '' }}>{{ $destination->name }}</option>
                            @endforeach
                        @else
                            <option value="" disabled>Belum ada data destinasi</option>
                        @endif
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Tanggal Mulai</label>
                        <input type="date" id="page_start_date" name="start_date" required value="{{ old('start_date') }}"
                               class="w-full text-sm px-3 py-2 border border-outline rounded-xl focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-surface transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Tanggal Selesai</label>
                        <input type="date" id="page_end_date" name="end_date" required value="{{ old('end_date') }}"
                               class="w-full text-sm px-3 py-2 border border-outline rounded-xl focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-surface transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Jumlah Peserta</label>
                        <input type="number" name="participants" min="1" required value="{{ old('participants', 1) }}" 
                               class="w-full text-sm px-3 py-2 border border-outline rounded-xl focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-surface transition-all">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-on-surface-variant mb-1">Lokasi Penjemputan</label>
                    <input type="text" name="pickup_location" required value="{{ old('pickup_location') }}"
                           placeholder="Nama Hotel / Bandara / Stasiun" 
                           class="w-full text-sm px-3 py-2 border border-outline rounded-xl focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-surface transition-all">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-on-surface-variant mb-1">Metode Pembayaran</label>
                    <select name="payment_method" required class="w-full text-sm px-3 py-2 border border-outline rounded-xl focus:ring-2 focus:ring-primary focus:border-primary outline-none bg-surface transition-all">
                        <option value="" disabled selected>-- Pilih Metode Pembayaran --</option>
                        <option value="Bank Transfer" {{ old('payment_method') == 'Bank Transfer' ? 'selected' : '' }}>Bank Transfer</option>
                        <option value="Credit Card" {{ old('payment_method') == 'Credit Card' ? 'selected' : '' }}>Credit Card</option>
                        <option value="E-wallet" {{ old('payment_method') == 'E-wallet' ? 'selected' : '' }}>E-wallet (Dana/OVO/GoPay)</option>
                    </select>
                </div>

                <div id="page_summary" class="p-4 bg-surface rounded-xl border border-outline-variant/60 hidden text-xs space-y-1.5">
                    <div class="flex justify-between text-on-surface-variant">
                        <span>Total Durasi:</span>
                        <span id="page_days" class="font-bold text-on-surface">0 Hari</span>
                    </div>
                    <div class="flex justify-between text-on-surface-variant pt-1.5 border-t border-outline-variant/40 text-sm font-bold">
                        <span>Estimasi Total Biaya:</span>
                        <span id="page_total" class="text-primary">Rp 0</span>
                    </div>
                </div>

                <button type="submit" class="w-full bg-primary hover:bg-primary-container text-white font-bold py-3.5 rounded-xl text-sm shadow-md transition-all active:scale-[0.98] mt-2">
                    Kirim Permintaan Booking
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    const startInput = document.getElementById('page_start_date');
    const endInput = document.getElementById('page_end_date');
    const summaryBox = document.getElementById('page_summary');
    const previewDays = document.getElementById('page_days');
    const previewTotal = document.getElementById('page_total');
    
    const pricePerDay = parseInt(document.getElementById('bookingPageContainer').getAttribute('data-price'));

    function calculatePrice() {
        if (startInput.value && endInput.value) {
            const start = new Date(startInput.value);
            const end = new Date(endInput.value);
            
            if (end >= start) {
                const diffTime = Math.abs(end - start);
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
                const totalCost = diffDays * pricePerDay;

                previewDays.innerText = `${diffDays} Hari`;
                previewTotal.innerText = `Rp ${totalCost.toLocaleString('id-ID')}`;
                summaryBox.classList.remove('hidden');
            } else {
                summaryBox.classList.add('hidden');
            }
        }
    }

    startInput.addEventListener('change', calculatePrice);
    endInput.addEventListener('change', calculatePrice);

    const today = new Date().toISOString().split('T')[0];
    startInput.setAttribute('min', today);
    startInput.addEventListener('change', function() {
        endInput.setAttribute('min', this.value);
    });
</script>
@endsection