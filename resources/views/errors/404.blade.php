@extends('layouts.main')

@section('title', '404 - Halaman Tidak Ditemukan')

@section('content')
<main>
    <section class="section" style="min-height: 80vh; display: flex; align-items: center; justify-content: center; text-align: center; background-color: var(--bg-white);">
        <div class="container">
            <div class="error-content" style="max-width: 800px; margin: 0 auto;">
                <div style="font-size: 8rem; font-weight: 800; color: var(--primary-light); line-height: 1; margin-bottom: 20px;">
                    404
                </div>
                
                <h1 style="font-size: 3rem; color: var(--text-color); margin-bottom: 25px; font-weight: 800;">
                    Halaman Tidak Ditemukan
                </h1>
                
                <div style="width: 60px; height: 4px; background: var(--primary-color); margin: 0 auto 35px;"></div>
                
                <p style="color: var(--text-light); font-size: 1.2rem; line-height: 1.8; margin-bottom: 50px; max-width: 550px; margin-left: auto; margin-right: auto;">
                    Maaf, halaman yang Anda cari tidak tersedia atau telah dipindahkan. Silakan kembali ke beranda untuk melanjutkan penelusuran.
                </p>
                
                <div class="btn-group">
                    <a href="/" class="btn btn-primary" style="padding: 18px 45px; font-size: 1.1rem; border-radius: 50px; box-shadow: 0 15px 30px rgba(0, 86, 179, 0.2);">
                        <i class="fas fa-home" style="margin-right: 12px;"></i> Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection

@section('extra_css')
<style>
    .error-content {
        animation: fadeInUp 0.8s ease-out;
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
@endsection
