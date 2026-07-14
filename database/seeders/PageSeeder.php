<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Data Awal Halaman Home
        Page::create([
            'slug' => 'home',
            'title' => 'Jelajahi Warisan Budaya & Keindahan Alam Toraja',
            'banner' => 'banners/default-home.jpg',
            'content' => '<p>Selamat datang di <strong>explore toraja.id</strong>. Kami siap membantu Anda menemukan pesona magis Tana Toraja, mulai dari keunikan tradisi leluhur, arsitektur megah Tongkonan, hingga keindahan negeri di atas awan yang memukau dunia.</p>',
            'extras' => [
                'hero_subtitle' => 'Eksplorasi destinasi wisata magis dan budaya autentik di Tana Toraja.',
                'button_text' => 'Mulai Petualangan',
                'button_url' => '/destinations'
            ]
        ]);

        // 2. Data Awal Halaman About
        Page::create([
            'slug' => 'about',
            'title' => 'Tentang explore toraja.id',
            'banner' => 'banners/default-about.jpg',
            'content' => '<p><strong>explore toraja.id</strong> adalah platform digital resmi yang didedikasikan untuk mengenalkan dan memfasilitasi perjalanan wisata terbaik ke Tana Toraja dan Toraja Utara. Kami bekerja sama dengan pemandu lokal profesional (Tour Guides) berpengalaman untuk memastikan Anda mendapatkan pengalaman liburan yang aman, nyaman, dan penuh makna sejarah.</p>',
            'extras' => null
        ]);

        // 3. Data Awal Halaman Contact
        Page::create([
            'slug' => 'contact',
            'title' => 'Hubungi Hub Layanan Kami',
            'banner' => 'banners/default-contact.jpg',
            'content' => '<p>Punya pertanyaan tentang paket wisata, pemesanan pemandu, atau rute perjalanan ke Toraja? Tim kami di pusat informasi Toraja siap membantu Anda kapan saja.</p>',
            'extras' => [
                'email' => 'info@exploretoraja.id',
                'phone' => '+62 812-3456-7890',
                'address' => 'Jl. Pongtiku No. 45, Rantepao, Tana Toraja, Sulawesi Selatan, Indonesia'
            ]
        ]);

        // 4. Data Awal Halaman FAQ
        Page::create([
            'slug' => 'faq',
            'title' => 'Pertanyaan yang Sering Diajukan (FAQ)',
            'banner' => 'banners/default-faq.jpg',
            'content' => '<h3>1. Kapan waktu terbaik berkunjung ke Toraja?</h3><p>Waktu terbaik adalah antara bulan Juni hingga September saat banyak upacara adat Rambu Solo\' (pemakaman) diadakan.</p><h3>2. Apakah aman berkunjung tanpa pemandu lokal?</h3><p>Sangat disarankan menggunakan Tour Guide lokal dari platform kami untuk memahami tata krama, sejarah situs pemakaman kuno seperti Londa atau Kete Kesu\'.</p><h3>3. Bagaimana cara memesan tiket atau tour?</h3><p>Anda bisa langsung mendaftar akun, memilih destinasi atau pemandu, dan melakukan pemesanan di menu Booking.</p>',
            'extras' => null
        ]);
    }
}