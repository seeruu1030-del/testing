<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CmsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('settings')->truncate();
        DB::table('sliders')->truncate();
        DB::table('about_sections')->truncate();
        DB::table('stats')->truncate();
        DB::table('features')->truncate();
        DB::table('testimonials')->truncate();
        DB::table('services')->truncate();
        DB::table('products')->truncate();
        DB::table('careers')->truncate();
        DB::table('news')->truncate();
        DB::table('faqs')->truncate();

        // Settings
        DB::table('settings')->insert([
            ['key' => 'site_email', 'value' => 'info@hexanusa.com', 'type' => 'text'],
            ['key' => 'site_phone', 'value' => '+62 21 1234 5678', 'type' => 'text'],
            ['key' => 'site_address', 'value' => 'Jakarta Pusat, Indonesia', 'type' => 'text'],
            ['key' => 'site_description', 'value' => 'Solusi teknologi terintegrasi untuk masa depan bisnis yang lebih baik.', 'type' => 'textarea'],
        ]);

        // Sliders
        DB::table('sliders')->insert([
            [
                'title' => 'Inovasi Digital Masa Depan',
                'description' => 'Hexa Nusa Corporation menghadirkan solusi teknologi terdepan untuk transformasi bisnis Anda.',
                'image' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&q=80&w=1920',
                'button_primary_text' => 'Layanan Kami',
                'button_primary_url' => '/services',
                'button_outline_text' => 'Konsultasi Gratis',
                'button_outline_url' => '/contact',
                'order' => 1
            ],
            [
                'title' => 'Analisis Data Akurat',
                'description' => 'Optimalkan potensi bisnis Anda dengan wawasan berbasis data yang mendalam dan strategis.',
                'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&q=80&w=1920',
                'button_primary_text' => 'Lihat Produk',
                'button_primary_url' => '/products',
                'button_outline_text' => 'Tentang Kami',
                'button_outline_url' => '/about',
                'order' => 2
            ],
            [
                'title' => 'Keamanan Siber Terpercaya',
                'description' => 'Lindungi aset digital perusahaan Anda dengan infrastruktur keamanan siber kelas dunia.',
                'image' => 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&q=80&w=1920',
                'button_primary_text' => 'Eksplorasi Solusi',
                'button_primary_url' => '/services',
                'button_outline_text' => 'Hubungi Kami',
                'button_outline_url' => '/contact',
                'order' => 3
            ],
        ]);

        // About Section
        DB::table('about_sections')->insert([
            'subtitle' => 'Profil Perusahaan',
            'title' => 'Mitra Strategis Untuk Pertumbuhan Berkelanjutan',
            'description' => 'Hexa Nusa Corporation adalah pemimpin dalam integrasi teknologi dan konsultasi bisnis. Kami membantu organisasi menavigasi kompleksitas era digital dengan solusi yang inovatif dan terukur.',
            'image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&q=80&w=800',
        ]);

        // Stats
        DB::table('stats')->insert([
            ['number' => '10+', 'label' => 'Tahun Pengalaman'],
            ['number' => '500+', 'label' => 'Proyek Selesai'],
            ['number' => '150+', 'label' => 'Klien Global'],
            ['number' => '50+', 'label' => 'Penghargaan'],
        ]);

        // Features
        DB::table('features')->insert([
            [
                'icon' => 'fas fa-rocket',
                'title' => 'Inovasi Tercepat',
                'description' => 'Kami selalu menggunakan teknologi terbaru untuk memberikan solusi yang paling efisien.'
            ],
            [
                'icon' => 'fas fa-users',
                'title' => 'Tim Ahli',
                'description' => 'Terdiri dari profesional berpengalaman di bidangnya masing-masing.'
            ],
            [
                'icon' => 'fas fa-handshake',
                'title' => 'Partner Terpercaya',
                'description' => 'Kepercayaan klien adalah prioritas utama kami dalam setiap kerjasama.'
            ],
        ]);

        // Testimonials
        DB::table('testimonials')->insert([
            [
                'client_name' => 'Andi Wijaya',
                'client_position' => 'CEO Tech Solutions',
                'message' => 'Pelayanan dari Hexa Nusa sangat luar biasa. Transformasi digital kami berjalan sangat mulus berkat tim mereka.',
                'stars' => 5
            ],
            [
                'client_name' => 'Santi Rahma',
                'client_position' => 'Marketing Director',
                'message' => 'Solusi data analisis yang diberikan membantu kami menaikkan profit hingga 40% dalam satu tahun terakhir.',
                'stars' => 5
            ],
        ]);

        // Services
        DB::table('services')->insert([
            [
                'title' => 'Software Development',
                'description' => 'Kami membangun aplikasi kustom yang tangguh dan skalabel. Mulai dari platform web perusahaan hingga aplikasi mobile iOS & Android yang berfokus pada pengalaman pengguna (UX).',
                'icon' => 'fas fa-laptop-code',
                'features' => json_encode(['Custom Web Applications', 'Mobile App Development', 'API Integration & Development'])
            ],
            [
                'title' => 'Cyber Security',
                'description' => 'Melindungi aset digital Anda adalah prioritas kami. Kami menyediakan audit keamanan mendalam, penetrasi testing, dan implementasi sistem pertahanan berlapis.',
                'icon' => 'fas fa-shield-alt',
                'features' => json_encode(['Vulnerability Assessment', 'Security Monitoring 24/7', 'Incident Response Plan'])
            ],
            [
                'title' => 'Cloud Solutions',
                'description' => 'Optimalkan biaya infrastruktur Anda dengan solusi cloud yang fleksibel. Kami membantu migrasi, manajemen, dan optimasi arsitektur cloud AWS, Azure, atau NusaCloud.',
                'icon' => 'fas fa-cloud',
                'features' => json_encode(['Cloud Migration Services', 'Managed Cloud Services', 'Serverless Architecture'])
            ],
        ]);

        // Products
        DB::table('products')->insert([
            [
                'name' => 'HexaERP 2.0',
                'description' => 'Sistem manajemen bisnis terpadu yang menyederhanakan seluruh alur kerja operasional Anda. Dari modul keuangan otomatis hingga manajemen rantai pasok yang cerdas.',
                'image' => 'https://images.unsplash.com/photo-1551288049-bbbda536339a?auto=format&fit=crop&q=80&w=800',
                'category' => 'Enterprise Resource Planning'
            ],
            [
                'name' => 'NusaCloud Platform',
                'description' => 'Infrastruktur cloud berkinerja tinggi dengan kedaulatan data di Indonesia. Memberikan kecepatan akses lokal dan keamanan data tingkat militer.',
                'image' => 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?auto=format&fit=crop&q=80&w=800',
                'category' => 'Cloud Computing'
            ],
        ]);

        // Careers
        DB::table('careers')->insert([
            [
                'title' => 'Senior Fullstack Developer (Node.js/React)',
                'department' => 'Engineering',
                'location' => 'Jakarta (Hybrid)',
                'type' => 'Full-time',
                'description' => 'Membangun aplikasi web berperforma tinggi menggunakan teknologi terkini.'
            ],
            [
                'title' => 'Technical Product Manager',
                'department' => 'Product',
                'location' => 'Jakarta',
                'type' => 'Full-time',
                'description' => 'Mengelola siklus hidup produk dari ide hingga peluncuran.'
            ],
            [
                'title' => 'UI/UX Designer (Mobile Experience)',
                'department' => 'Design',
                'location' => 'Remote',
                'type' => 'Project-based',
                'description' => 'Merancang pengalaman pengguna yang intuitif untuk platform mobile.'
            ],
        ]);

        // News
        DB::table('news')->insert([
            [
                'title' => 'Hexa Nusa Meluncurkan Layanan Cloud Baru',
                'content' => 'Layanan cloud terbaru kami, NusaCloud, resmi diluncurkan hari ini dengan fokus pada kedaulatan data Indonesia.',
                'image' => 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&q=80&w=800',
                'author' => 'Admin',
                'date' => '2026-05-15'
            ],
            [
                'title' => 'Pentingnya Keamanan Siber bagi UMKM',
                'content' => 'Keamanan siber bukan hanya untuk perusahaan besar. Pelajari cara melindungi bisnis kecil Anda dari ancaman digital.',
                'image' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&q=80&w=800',
                'author' => 'Security Expert',
                'date' => '2026-06-01'
            ],
        ]);
        
        // FAQ
        DB::table('faqs')->insert([
            [
                'question' => 'Apa itu Hexa Nusa Corporation?',
                'answer' => 'Hexa Nusa Corporation adalah perusahaan penyedia solusi teknologi terintegrasi yang berfokus pada transformasi digital, keamanan siber, dan analisis data.',
                'order' => 1
            ],
            [
                'question' => 'Layanan apa saja yang ditawarkan?',
                'answer' => 'Kami menawarkan berbagai layanan IT mulai dari Software Development, Cyber Security, hingga Cloud Solutions yang disesuaikan dengan kebutuhan bisnis Anda.',
                'order' => 2
            ],
            [
                'question' => 'Bagaimana cara menghubungi tim support?',
                'answer' => 'Anda dapat menghubungi tim support kami melalui email di support@hexanusa.com atau melalui nomor telepon yang tertera di halaman kontak kami.',
                'order' => 3
            ],
            [
                'question' => 'Apakah Hexa Nusa melayani proyek skala kecil?',
                'answer' => 'Meskipun kami fokus pada solusi enterprise, kami juga memiliki paket khusus untuk startup dan UMKM yang ingin memulai transformasi digital.',
                'order' => 4
            ],
        ]);
        
        // Ensure at least one admin user
        DB::table('users')->insertOrIgnore([
            'name' => 'Admin Hexa',
            'email' => 'test@example.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
