@extends('layouts.main')

@section('title', 'Tentang Kami')

@section('content')
    <main>
        <section class="page-header header-about">
            <div class="container">
                <h1 class="animate-up">Tentang Kami</h1>
            </div>
        </section>

        <section class="section">
            <div class="container">
                <div class="about-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center;">
                    <div class="scroll-reveal-left">
                        <span class="section-subtitle" style="color: var(--primary-color); font-weight: 700; text-transform: uppercase; letter-spacing: 2px; display: block; margin-bottom: 10px;">Siapa Kami</span>
                        <h2 style="font-size: 2.5rem; margin-bottom: 25px; line-height: 1.2;">Dedikasi untuk Inovasi Digital Sejak 2010</h2>
                        <p style="font-size: 1.1rem; color: var(--text-light); margin-bottom: 20px;">Hexa Nusa Corporation adalah perusahaan teknologi terkemuka yang berbasis di Jakarta, Indonesia. Kami mengkhususkan diri dalam memberikan solusi transformasi digital yang komprehensif untuk perusahaan skala menengah hingga besar.</p>
                        <p style="font-size: 1.1rem; color: var(--text-light);">Dengan tim yang terdiri dari lebih dari 100 profesional berpengalaman, kami telah membantu ratusan bisnis mengoptimalkan operasional mereka, meningkatkan keamanan data, dan mencapai pertumbuhan yang berkelanjutan melalui teknologi tepat guna.</p>
                    </div>
                    <div class="scroll-reveal-right">
                        <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&q=80&w=800" alt="Team Work" style="width: 100%; border-radius: 20px; box-shadow: var(--shadow);">
                    </div>
                </div>
            </div>
        </section>

        <section id="vision" class="section bg-light">
            <div class="container">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px;">
                    <div style="background: white; padding: 40px; border-radius: 20px; box-shadow: var(--shadow);">
                        <div style="width: 60px; height: 60px; background: var(--primary-light); color: var(--primary-color); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 20px;">
                            <i class="fas fa-eye"></i>
                        </div>
                        <h3 style="font-size: 1.8rem; margin-bottom: 15px;">Visi Kami</h3>
                        <p style="color: var(--text-light);">Menjadi mitra teknologi pilihan utama yang diakui secara global dalam mendorong inovasi dan transformasi digital yang memberikan dampak nyata bagi masyarakat.</p>
                    </div>
                    <div style="background: white; padding: 40px; border-radius: 20px; box-shadow: var(--shadow);">
                        <div style="width: 60px; height: 60px; background: var(--primary-light); color: var(--primary-color); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 20px;">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <h3 style="font-size: 1.8rem; margin-bottom: 15px;">Misi Kami</h3>
                        <ul style="list-style: none; color: var(--text-light);">
                            <li style="margin-bottom: 10px;"><i class="fas fa-check-circle" style="color: var(--primary-color); margin-right: 10px;"></i> Mengembangkan solusi perangkat lunak kelas dunia yang terukur.</li>
                            <li style="margin-bottom: 10px;"><i class="fas fa-check-circle" style="color: var(--primary-color); margin-right: 10px;"></i> Memberikan layanan konsultasi strategis berbasis data.</li>
                            <li style="margin-bottom: 10px;"><i class="fas fa-check-circle" style="color: var(--primary-color); margin-right: 10px;"></i> Menciptakan ekosistem kerja yang mendukung pertumbuhan talenta IT.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="container text-center">
                <span class="section-subtitle" style="color: var(--primary-color); font-weight: 700; text-transform: uppercase; letter-spacing: 2px;">Nilai Inti</span>
                <h2 style="margin-bottom: 50px;">Apa yang Menjadi Landasan Kami</h2>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px;">
                    <div class="value-item" style="padding: 30px; text-align: center;">
                        <i class="fas fa-shield-halved fa-3x" style="color: var(--primary-color); margin-bottom: 20px;"></i>
                        <h4>Integritas</h4>
                        <p>Kami menjunjung tinggi kejujuran dan standar etika tertinggi dalam setiap interaksi bisnis.</p>
                    </div>
                    <div class="value-item" style="padding: 30px; text-align: center;">
                        <i class="fas fa-lightbulb fa-3x" style="color: var(--primary-color); margin-bottom: 20px;"></i>
                        <h4>Inovasi</h4>
                        <p>Terus mengeksplorasi teknologi baru untuk memberikan solusi yang lebih cerdas dan efisien.</p>
                    </div>
                    <div class="value-item" style="padding: 30px; text-align: center;">
                        <i class="fas fa-users fa-3x" style="color: var(--primary-color); margin-bottom: 20px;"></i>
                        <h4>Kolaborasi</h4>
                        <p>Bekerja bersama sebagai satu tim dan mitra bagi klien untuk mencapai tujuan bersama.</p>
                    </div>
                    <div class="value-item" style="padding: 30px; text-align: center;">
                        <i class="fas fa-award fa-3x" style="color: var(--primary-color); margin-bottom: 20px;"></i>
                        <h4>Keunggulan</h4>
                        <p>Berkomitmen untuk memberikan hasil kerja dengan kualitas terbaik tanpa kompromi.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="team" class="section bg-light">
            <div class="container text-center">
                <span class="section-subtitle" style="color: var(--primary-color); font-weight: 700; text-transform: uppercase; letter-spacing: 2px;">Para Profesional</span>
                <h2 style="margin-bottom: 15px;">Tim Kepemimpinan Kami</h2>
                <p style="max-width: 600px; margin: 0 auto 50px;">Didukung oleh para pemimpin visioner yang memiliki pengalaman luas di industri teknologi informasi.</p>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px;">
                    <div class="team-card" style="background: white; padding: 40px; border-radius: 20px; box-shadow: var(--shadow); transition: var(--transition);">
                        <div style="width: 120px; height: 120px; background: #eee; border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                            <img src="https://i.pravatar.cc/150?u=budi" alt="Budi" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        <h4 style="font-size: 1.3rem;">Budi Santoso</h4>
                        <p style="color: var(--primary-color); font-weight: 600; margin-bottom: 15px;">Chief Executive Officer</p>
                        <p style="font-size: 0.9rem; color: var(--text-light);">Berpengalaman lebih dari 20 tahun dalam memimpin transformasi digital di berbagai industri.</p>
                    </div>
                    <div class="team-card" style="background: white; padding: 40px; border-radius: 20px; box-shadow: var(--shadow); transition: var(--transition);">
                        <div style="width: 120px; height: 120px; background: #eee; border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                            <img src="https://i.pravatar.cc/150?u=siti" alt="Siti" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        <h4 style="font-size: 1.3rem;">Siti Aminah</h4>
                        <p style="color: var(--primary-color); font-weight: 600; margin-bottom: 15px;">Chief Technology Officer</p>
                        <p style="font-size: 0.9rem; color: var(--text-light);">Arsitek di balik solusi teknologi inovatif Hexa Nusa dengan spesialisasi AI dan Cloud.</p>
                    </div>
                    <div class="team-card" style="background: white; padding: 40px; border-radius: 20px; box-shadow: var(--shadow); transition: var(--transition);">
                        <div style="width: 120px; height: 120px; background: #eee; border-radius: 50%; margin: 0 auto 20px; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                            <img src="https://i.pravatar.cc/150?u=andi" alt="Andi" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        <h4 style="font-size: 1.3rem;">Andi Wijaya</h4>
                        <p style="color: var(--primary-color); font-weight: 600; margin-bottom: 15px;">Director of Operations</p>
                        <p style="font-size: 0.9rem; color: var(--text-light);">Memastikan keunggulan operasional dan pengiriman layanan yang tepat waktu bagi seluruh klien.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
