@extends('layouts.main')

@section('title', 'Berita')

@section('content')
    <main>
        <section class="page-header header-news">
            <div class="container">
                <h1 class="animate-up">Berita & Wawasan</h1>
            </div>
        </section>

        <section class="section">
            <div class="container">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 30px;">
                    @foreach($news as $article)
                    <article style="background: white; border-radius: 20px; overflow: hidden; box-shadow: var(--shadow); transition: var(--transition);">
                        <div style="height: 250px; overflow: hidden;">
                            <img src="{{ $article->image }}" alt="{{ $article->title }}" style="width: 100%; height: 100%; object-fit: cover; transition: var(--transition);">
                        </div>
                        <div style="padding: 30px;">
                            <div style="display: flex; gap: 15px; margin-bottom: 15px; font-size: 0.85rem; color: var(--text-light);">
                                <span><i class="fas fa-calendar-alt" style="color: var(--primary-color);"></i> {{ \Carbon\Carbon::parse($article->date)->format('d M Y') }}</span>
                                <span><i class="fas fa-user" style="color: var(--primary-color);"></i> {{ $article->author }}</span>
                            </div>
                            <h3 style="margin-bottom: 15px; line-height: 1.4;">{{ $article->title }}</h3>
                            <p style="color: var(--text-light); margin-bottom: 20px;">{{ Str::limit($article->content, 120) }}</p>
                            <a href="#" style="color: var(--primary-color); font-weight: 700; display: flex; align-items: center; gap: 10px;">Baca Selengkapnya <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </article>
                    @endforeach
                </div>
            </div>
        </section>
    </main>
@endsection
