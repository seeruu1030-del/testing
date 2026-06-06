@extends('layouts.main')

@section('title', 'Beranda')

@section('content')
<main>
    <!-- Slider Section -->
    <section id="home" class="hero-slider">
        <div class="slider-container">
            @foreach($sliders as $index => $slider)
            <div class="slide {{ $index == 0 ? 'active' : '' }}" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('{{ $slider->image }}');">
                <div class="container">
                    <div class="slide-content">
                        <h1 class="animate-up">{{ $slider->title }}</h1>
                        <p class="animate-up delay-1">{{ $slider->description }}</p>
                        <div class="hero-btns animate-up delay-2">
                            @if($slider->button_primary_text)
                            <a href="{{ $slider->button_primary_url }}" class="btn btn-primary">{{ $slider->button_primary_text }}</a>
                            @endif
                            @if($slider->button_outline_text)
                            <a href="{{ $slider->button_outline_url }}" class="btn btn-outline-white">{{ $slider->button_outline_text }}</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

            <!-- Slider Controls -->
            <div class="slider-controls">
                <button id="prev-slide"><i class="fas fa-chevron-left"></i></button>
                <button id="next-slide"><i class="fas fa-chevron-right"></i></button>
            </div>
            <div class="slider-dots"></div>
        </div>
    </section>

    <!-- Brief About -->
    <section class="about section">
        <div class="container">
            <div class="about-wrapper">
                <div class="about-img scroll-reveal-left">
                    @if($about && $about->image)
                        <img src="{{ $about->image }}" alt="About" style="width: 100%; border-radius: 20px; box-shadow: var(--shadow);">
                    @else
                        <div class="img-placeholder">
                            <i class="fas fa-city"></i>
                        </div>
                    @endif
                </div>
                <div class="about-content scroll-reveal-right">
                    <span class="section-subtitle">{{ $about->subtitle ?? 'Profil Perusahaan' }}</span>
                    <h2>{!! str_replace('Pertumbuhan', '<span>Pertumbuhan</span>', e($about->title ?? 'Mitra Strategis Untuk Pertumbuhan Berkelanjutan')) !!}</h2>
                    <p>{{ $about->description ?? '' }}</p>
                    <a href="/about" class="btn btn-primary">Selengkapnya</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Preview Section -->
    <section class="services-preview section bg-light">
        <div class="container">
            <div class="section-header text-center scroll-reveal">
                <span class="section-subtitle">Layanan Unggulan</span>
                <h2>Solusi <span>Terbaik</span> Kami</h2>
            </div>
            <div class="why-grid">
                @foreach($services as $service)
                <div class="why-item scroll-reveal" style="background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                    <div class="why-icon" style="margin-bottom: 25px;"><i class="{{ $service->icon }}"></i></div>
                    <h3>{{ $service->title }}</h3>
                    <p>{{ Str::limit($service->description, 100) }}</p>
                    <a href="/services" style="color: var(--primary-color); font-weight: 700; font-size: 0.9rem; display: inline-block; mt-4;">Detail <i class="fas fa-arrow-right ml-1"></i></a>
                </div>
                @endforeach
            </div>
            <div class="text-center mt-10">
                <a href="/services" class="btn btn-outline-primary">Lihat Semua Layanan</a>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats section bg-primary">
        <div class="container">
            <div class="stats-grid">
                @foreach($stats as $stat)
                <div class="stat-item scroll-reveal">
                    <h2 class="stat-number">{{ $stat->number }}</h2>
                    <p>{{ $stat->label }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="why-us section">
        <div class="container">
            <div class="section-header text-center scroll-reveal">
                <span class="section-subtitle">Mengapa Memilih Kami</span>
                <h2>Keunggulan <span>Hexa Nusa</span></h2>
            </div>
            <div class="why-grid">
                @foreach($features as $feature)
                <div class="why-item scroll-reveal">
                    <div class="why-icon"><i class="{{ $feature->icon }}"></i></div>
                    <h3>{{ $feature->title }}</h3>
                    <p>{{ $feature->description }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Latest News Section -->
    <section class="latest-news section bg-light">
        <div class="container">
            <div class="section-header text-center scroll-reveal">
                <span class="section-subtitle">Berita Terbaru</span>
                <h2>Wawasan <span>Teknologi</span></h2>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; margin-top: 50px;">
                @foreach($latestNews as $news)
                <article class="scroll-reveal" style="background: white; border-radius: 20px; overflow: hidden; box-shadow: var(--shadow);">
                    <div style="height: 200px; overflow: hidden;">
                        <img src="{{ $news->image }}" alt="{{ $news->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div style="padding: 25px;">
                        <span style="font-size: 0.8rem; color: var(--primary-color); font-weight: 700;">{{ \Carbon\Carbon::parse($news->date)->format('d M Y') }}</span>
                        <h4 style="margin: 10px 0; font-size: 1.2rem;">{{ Str::limit($news->title, 50) }}</h4>
                        <a href="/news" style="color: var(--text-color); font-weight: 700; font-size: 0.85rem;">Baca Selengkapnya <i class="fas fa-chevron-right ml-1" style="font-size: 0.7rem;"></i></a>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Partners Section -->
    <section class="partners section">
        <div class="container">
            <div class="text-center mb-10">
                <p style="text-transform: uppercase; letter-spacing: 3px; font-weight: 700; color: #ccc; font-size: 0.8rem;">Dipercaya Oleh Instansi Pemerintahan & Pendidikan</p>
            </div>
            <div style="display: flex; flex-wrap: wrap; justify-content: center; align-items: center; gap: 40px; opacity: 0.6;">
                <div style="text-align: center; width: 150px;">
                    <i class="fas fa-landmark fa-3x mb-3" style="color: #0056b3;"></i>
                    <p style="font-size: 0.75rem; font-weight: 700; color: var(--text-color);">Pemprov Jawa Barat</p>
                </div>
                <div style="text-align: center; width: 150px;">
                    <i class="fas fa-building-columns fa-3x mb-3" style="color: #0056b3;"></i>
                    <p style="font-size: 0.75rem; font-weight: 700; color: var(--text-color);">Dinas Pendidikan</p>
                </div>
                <div style="text-align: center; width: 150px;">
                    <i class="fas fa-mountain-city fa-3x mb-3" style="color: #0056b3;"></i>
                    <p style="font-size: 0.75rem; font-weight: 700; color: var(--text-color);">Pemkab Cianjur</p>
                </div>
                <div style="text-align: center; width: 150px;">
                    <i class="fas fa-school fa-3x mb-3" style="color: #0056b3;"></i>
                    <p style="font-size: 0.75rem; font-weight: 700; color: var(--text-color);">Instansi Sekolah</p>
                </div>
                <div style="text-align: center; width: 150px;">
                    <i class="fas fa-graduation-cap fa-3x mb-3" style="color: #0056b3;"></i>
                    <p style="font-size: 0.75rem; font-weight: 700; color: var(--text-color);">Lembaga Pendidikan</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials section bg-light">
        <div class="container">
            <div class="section-header text-center scroll-reveal">
                <span class="section-subtitle">Testimoni</span>
                <h2>Apa Kata <span>Klien Kami</span></h2>
            </div>
            <div class="testimonial-grid">
                @foreach($testimonials as $testimonial)
                <div class="testimonial-card scroll-reveal">
                    <div class="stars">
                        @for($i = 0; $i < $testimonial->stars; $i++)
                        <i class="fas fa-star"></i>
                        @endfor
                    </div>
                    <p>"{{ $testimonial->message }}"</p>
                    <div class="client-info">
                        <h4>{{ $testimonial->client_name }}</h4>
                        <span>{{ $testimonial->client_position }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta section" style="background: linear-gradient(45deg, var(--primary-color), var(--primary-dark)); color: white; text-align: center;">
        <div class="container">
            <h2 style="font-size: 2.5rem; margin-bottom: 20px;">Siap Mengakselerasi Bisnis Anda?</h2>
            <p style="font-size: 1.1rem; opacity: 0.9; max-width: 700px; margin: 0 auto 40px;">Hubungi kami hari ini untuk konsultasi gratis mengenai solusi teknologi yang tepat bagi tantangan bisnis Anda.</p>
            <div style="display: flex; justify-content: center; gap: 20px;">
                <a href="/contact" class="btn btn-outline-white" style="padding: 15px 40px;">Mulai Sekarang</a>
                <a href="https://wa.me/622112345678" class="btn" style="background: #25D366; color: white; padding: 15px 40px; display: flex; align-items: center;">
                    <i class="fab fa-whatsapp mr-2" style="font-size: 1.2rem;"></i> WhatsApp Kami
                </a>
            </div>
        </div>
    </section>
</main>
@endsection
