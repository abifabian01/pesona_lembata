@extends('layouts.app')

@section('title', 'Paket Wisata Lembata')

@section('content')

<!-- HERO -->
<section class="hero paket-hero">
    <h1>Paket Wisata Lembata</h1>
    <p>Temukan pengalaman wisata terbaik di Lembata</p>
</section>

<!-- GRID PAKET WISATA -->
<section class="paket-grid-section">
    <div class="paket-grid">
        <!-- Contoh paket wisata -->
        <div class="paket-card">
            <div class="paket-img" style="background-image: url('/img/pantai_exotis.webp');"></div>
            <div class="paket-title">Pantai Eksotis</div>
            <div class="paket-desc">Nikmati pasir putih dan ombak tenang di pantai eksotis Lembata.</div>
            <a href="#" class="paket-btn">Lihat Detail</a>
        </div>

        <div class="paket-card">
            <div class="paket-img" style="background-image: url('/img/trekking_mountains.webp');"></div>
            <div class="paket-title">Trekking Alam</div>
            <div class="paket-desc">Jelajahi perbukitan dan alam liar Lembata dengan pengalaman trekking seru.</div>
            <a href="#" class="paket-btn">Lihat Detail</a>
        </div>

        <div class="paket-card">
            <div class="paket-img" style="background-image: url('/img/kuliner_local.webp');"></div>
            <div class="paket-title">Kuliner Lokal</div>
            <div class="paket-desc">Cicipi cita rasa khas Lembata dengan paket kuliner terbaik.</div>
            <a href="#" class="paket-btn">Lihat Detail</a>
        </div>

        <div class="paket-card">
            <div class="paket-img" style="background-image: url('/img/budaya_tradisional.webp');"></div>
            <div class="paket-title">Wisata Budaya</div>
            <div class="paket-desc">Kenali tradisi dan budaya autentik masyarakat Lembata.</div>
            <a href="#" class="paket-btn">Lihat Detail</a>
        </div>
    </div>
</section>

@endsection
