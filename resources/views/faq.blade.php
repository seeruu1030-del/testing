@extends('layouts.main')

@section('title', 'FAQ')

@section('content')
    <main>
        <section class="page-header" style="background-image: linear-gradient(rgba(0, 86, 179, 0.8), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&q=80&w=1920');">
            <div class="container">
                <h1 class="animate-up">Frequently Asked Questions</h1>
            </div>
        </section>

        <section class="section">
            <div class="container">
                <div class="text-center" style="margin-bottom: 60px;">
                    <span class="section-subtitle" style="color: var(--primary-color); font-weight: 700; text-transform: uppercase; letter-spacing: 2px;">Bantuan</span>
                    <h2 style="font-size: 2.5rem; margin-top: 10px;">Pertanyaan yang Sering Diajukan</h2>
                    <p style="max-width: 700px; margin: 20px auto 0; color: var(--text-light);">Temukan jawaban cepat untuk pertanyaan umum mengenai layanan dan solusi Hexa Nusa Corporation.</p>
                </div>

                <div style="max-width: 800px; margin: 0 auto;">
                    @foreach($faqs as $faq)
                    <div class="faq-item" style="margin-bottom: 20px; background: white; border-radius: 12px; box-shadow: var(--shadow); overflow: hidden;">
                        <div class="faq-question" style="padding: 25px; cursor: pointer; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eee;">
                            <h4 style="margin: 0; font-size: 1.1rem; color: var(--text-color);">{{ $faq->question }}</h4>
                            <i class="fas fa-chevron-down text-blue-500"></i>
                        </div>
                        <div class="faq-answer" style="padding: 25px; color: var(--text-light); line-height: 1.8;">
                            {{ $faq->answer }}
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="section bg-light">
            <div class="container text-center">
                <h3>Masih memiliki pertanyaan?</h3>
                <p style="margin: 20px 0 30px; color: var(--text-light);">Jika Anda tidak menemukan jawaban yang Anda cari, jangan ragu untuk menghubungi kami.</p>
                <a href="/contact" class="btn btn-primary">Hubungi Kami</a>
            </div>
        </section>
    </main>
@endsection

@section('extra_js')
<script>
    document.querySelectorAll('.faq-question').forEach(item => {
        item.addEventListener('click', () => {
            const answer = item.nextElementSibling;
            const icon = item.querySelector('i');
            
            // Toggle answer visibility
            if (answer.style.display === 'block') {
                answer.style.display = 'none';
                icon.style.transform = 'rotate(0deg)';
            } else {
                answer.style.display = 'block';
                icon.style.transform = 'rotate(180deg)';
            }
        });
    });
</script>
<style>
    .faq-answer { display: none; }
    .faq-question i { transition: transform 0.3s ease; }
</style>
@endsection
