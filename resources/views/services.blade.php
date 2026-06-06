@extends('layouts.main')

@section('title', 'Layanan')

@section('content')
<main>
    <section class="page-header header-services">
        <div class="container">
            <h1 class="animate-up">Layanan Kami</h1>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="text-center" style="margin-bottom: 60px;">
                <span class="section-subtitle" style="color: var(--primary-color); font-weight: 700; text-transform: uppercase; letter-spacing: 2px;">Solusi Enterprise</span>
                <h2 style="font-size: 2.5rem; margin-top: 10px;">Layanan IT Terintegrasi</h2>
                <p style="max-width: 700px; margin: 20px auto 0; color: var(--text-light);">Kami menyediakan spektrum layanan teknologi informasi yang luas untuk membantu bisnis Anda beradaptasi dan berkembang di era digital yang kompetitif.</p>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 30px;">
                @foreach($services as $service)
                <div class="service-card" style="padding: 50px; background: white; border-radius: 20px; box-shadow: var(--shadow); transition: var(--transition); border-bottom: 5px solid transparent;">
                    <i class="{{ $service->icon }} fa-3x" style="color: var(--primary-color); margin-bottom: 25px;"></i>
                    <h3 style="margin-bottom: 15px;">{{ $service->title }}</h3>
                    <p style="color: var(--text-light); margin-bottom: 20px;">{{ $service->description }}</p>
                    @if($service->features)
                    <ul style="list-style: none; font-size: 0.9rem; color: var(--text-light);">
                        @foreach(json_decode($service->features) as $feature)
                        <li style="margin-bottom: 8px;"><i class="fas fa-check" style="color: var(--primary-color); margin-right: 10px;"></i> {{ $feature }}</li>
                        @endforeach
                    </ul>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Rest of the static sections like Methodology ... -->
</main>
@endsection
