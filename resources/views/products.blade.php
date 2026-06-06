@extends('layouts.main')

@section('title', 'Produk')

@section('content')
    <main>
        <section class="page-header header-products">
            <div class="container">
                <h1 class="animate-up">Produk Unggulan</h1>
            </div>
        </section>

        <section class="section">
            <div class="container">
                <div class="text-center" style="margin-bottom: 60px;">
                    <span class="section-subtitle" style="color: var(--primary-color); font-weight: 700; text-transform: uppercase; letter-spacing: 2px;">Inovasi Perangkat Lunak</span>
                    <h2 style="font-size: 2.5rem; margin-top: 10px;">Solusi Produk Masa Depan</h2>
                    <p style="max-width: 700px; margin: 20px auto 0; color: var(--text-light);">Kami menghadirkan jajaran produk perangkat lunak yang dirancang untuk menjawab tantangan spesifik di berbagai sektor industri.</p>
                </div>

                <div style="display: grid; grid-template-columns: 1fr; gap: 80px;">
                    @foreach($products as $index => $product)
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center;">
                        <div style="{{ $index % 2 != 0 ? 'order: 2;' : '' }}">
                            <img src="{{ $product->image }}" alt="{{ $product->name }}" style="width: 100%; border-radius: 20px; box-shadow: var(--shadow);">
                        </div>
                        <div style="{{ $index % 2 != 0 ? 'order: 1;' : '' }}">
                            <span style="background: var(--primary-light); color: var(--primary-color); padding: 5px 15px; border-radius: 20px; font-weight: 600; font-size: 0.8rem; text-transform: uppercase;">{{ $product->category }}</span>
                            <h3 style="font-size: 2.2rem; margin: 15px 0;">{{ $product->name }}</h3>
                            <p style="color: var(--text-light); margin-bottom: 25px;">{{ $product->description }}</p>
                            <a href="#" class="btn btn-primary">Lihat Detail</a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>
    </main>
@endsection
