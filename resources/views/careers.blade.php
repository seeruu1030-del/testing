@extends('layouts.main')

@section('title', 'Karir')

@section('content')
    <main>
        <section class="page-header header-careers">
            <div class="container">
                <h1 class="animate-up">Karir di Hexa Nusa</h1>
            </div>
        </section>

        <section class="section">
            <div class="container">
                <div class="text-center" style="margin-bottom: 60px;">
                    <span class="section-subtitle" style="color: var(--primary-color); font-weight: 700; text-transform: uppercase; letter-spacing: 2px;">Bergabung dengan Kami</span>
                    <h2 style="font-size: 2.5rem; margin-top: 10px;">Wujudkan Ide Anda Menjadi Realita</h2>
                    <p style="max-width: 700px; margin: 20px auto 0; color: var(--text-light);">Di Hexa Nusa, kami percaya bahwa inovasi lahir dari keberagaman perspektif dan kebebasan untuk bereksperimen.</p>
                </div>

                <div style="background: var(--bg-light); padding: 60px; border-radius: 20px;">
                    <h3 style="text-align: center; margin-bottom: 40px;">Posisi Terbuka</h3>
                    <div class="jobs-list">
                        @foreach($careers as $career)
                        <div class="job-item" style="padding: 30px; background: white; border-radius: 15px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 5px 15px rgba(0,0,0,0.02); transition: var(--transition);">
                            <div>
                                <span style="font-size: 0.8rem; color: var(--primary-color); font-weight: 700; text-transform: uppercase;">{{ $career->department }}</span>
                                <h4 style="margin: 5px 0;">{{ $career->title }}</h4>
                                <p style="font-size: 0.9rem; color: var(--text-light);"><i class="fas fa-map-marker-alt"></i> {{ $career->location }} | {{ $career->type }}</p>
                            </div>
                            <a href="#" class="btn btn-outline-primary" style="border: 2px solid var(--primary-color); padding: 10px 25px; border-radius: 50px; font-weight: 600; color: var(--primary-color);">Detail Posisi</a>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
