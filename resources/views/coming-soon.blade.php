@extends('layouts.main')

@section('title', 'Coming Soon')

@section('content')
<main>
    <section class="section" style="min-height: 80vh; display: flex; align-items: center; justify-content: center; text-align: center; background-color: var(--bg-white);">
        <div class="container">
            <div class="coming-soon-content" style="max-width: 800px; margin: 0 auto;">
                <div class="logo" style="font-size: 3.5rem; margin-bottom: 40px; font-weight: 800; letter-spacing: -2px;">
                    Hexa<span style="color: var(--primary-color);">Nusa</span>
                </div>
                
                <h1 style="font-size: 4.5rem; color: var(--text-color); margin-bottom: 25px; line-height: 1; font-weight: 800; text-transform: uppercase; letter-spacing: 2px;">
                    Coming Soon
                </h1>
                
                <div style="width: 80px; height: 4px; background: var(--primary-color); margin: 0 auto 35px;"></div>
                
                <p style="color: var(--text-light); font-size: 1.25rem; line-height: 1.8; margin-bottom: 50px; max-width: 600px; margin-left: auto; margin-right: auto;">
                    Fitur atau layanan ini akan tersedia dalam waktu dekat untuk Anda. <br>Terus pantau perkembangan terbaru dari kami, ya!
                </p>
                
                <div class="btn-group">
                    <a href="/" class="btn btn-primary" style="padding: 18px 45px; font-size: 1.1rem; border-radius: 50px; box-shadow: 0 15px 30px rgba(0, 86, 179, 0.2);">
                        <i class="fas fa-arrow-left" style="margin-right: 12px;"></i> Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection

@section('extra_css')
<style>
    .coming-soon-content {
        animation: scaleIn 1s cubic-bezier(0.165, 0.84, 0.44, 1);
    }
    
    @keyframes scaleIn {
        from {
            opacity: 0;
            transform: scale(0.95);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    @media (max-width: 768px) {
        .coming-soon-content h1 {
            font-size: 3rem !important;
        }
        .coming-soon-content .logo {
            font-size: 2.5rem !important;
        }
    }
</style>
@endsection
