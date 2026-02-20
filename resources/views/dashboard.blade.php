@extends('layouts.app')

@section('title', 'PESONA LEMBATA')

@section('content')


<!-- NAVBAR -->
<nav>
  <h2>DISPAREKRAF Kab. Lembata</h2>
  <ul>
    <li><a href="#">Beranda</a></li>
    <li>
      <a href="#">Layanan</a>
      <ul>
        <li><a href="{{ route('destinasi') }}">Destinasi</a></li>
        <li><a href="{{ route('penginapan') }}">Penginapan</a></li>
        <li><a href="{{ route('restoran') }}">Restoran</a></li>
        <li><a href="{{ route('travel') }}">Travel Agent</a></li>

        <li><a href="#">How to Get to Lembata</a></li>
      </ul>
    </li>
    <li>
      <a href="#tentang">Tentang</a>
      <ul>
        <li><a href="#">Selamat Datang Di Lembata</a></li>
        <li><a href="#">Peta Lembata</a></li>
        <li><a href="#">Lembata Selayang Pandang</a></li>
      </ul>
    </li>
    <li><a href="#kontak">Kontak</a></li>
  </ul>
</nav>

<!-- HERO -->
<section class="hero">
  <h1>Pesona Lembata</h1>
  <p>Explore the beauty of the last paradise</p>

  <div class="card-grid">
    <a href="{{ route('destinasi') }}" class="card card-link">
        <div class="card-img"
           style="background-image:url('https://images.unsplash.com/photo-1501785888041-af3ef285b470')">
         </div>
       <div class="card-title">Destinasi</div>
   </a>

    <a href="{{ route('penginapan') }}" class="card card-link">
        <div class="card-img"
           style="background-image:url('https://images.unsplash.com/photo-1501785888041-af3ef285b470')">
         </div>
       <div class="card-title">Penginapan</div>
   </a>

    <a href="{{ route('restoran') }}" class="card card-link">
        <div class="card-img"
           style="background-image:url('https://images.unsplash.com/photo-1501785888041-af3ef285b470')">
         </div>
       <div class="card-title">Restoran & Caffe</div>
   </a>

    <a href="{{ route('travel') }}" class="card card-link">
        <div class="card-img"
           style="background-image:url('https://images.unsplash.com/photo-1501785888041-af3ef285b470')">
         </div>
       <div class="card-title">Travel Agent</div>
   </a>

  </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="cta-wrapper">
        <!-- CTA 1: Tour Guide di Kiri -->
        <div class="cta-card">
            <div class="cta-img">
                <img src="/img/cta.png" alt="Tour Guide Lembata">
            </div>
            <div class="cta-text">
                <h2>Tour Guide Profesional</h2>
                <p>Jelajahi Lembata dengan pemandu wisata berpengalaman yang siap memberikan pengalaman terbaik.</p>
                <div class="cta-btn-wrapper">
                    <a href="#" class="cta-btn">Pesan Sekarang</a>
                </div>
            </div>
        </div>

        <!-- CTA 2: Paket Wisata di Kanan -->
        <div class="cta-card">
            <div class="cta-img">
                <img src="/img/cta.png" alt="Paket Wisata Lembata">
            </div>
            <div class="cta-text">
                <h2>Paket Wisata Terbaik</h2>
                <p>Jelajahi keindahan alam, pantai, dan budaya Lembata dengan paket wisata menarik kami.</p>
                <div class="cta-btn-wrapper">
                    <a href="{{ route('paket-wisata') }}" class="cta-btn">Check Now!</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- BERITA/TIMELINE SECTION -->
<section class="news-section">
  <div class="news-container">
    <div class="news-header">
      <h2>Berita Terkini</h2>
      <p>Update terbaru tentang wisata dan destinasi di Lembata</p>
    </div>
    
    <div class="news-grid">
      <article class="news-card">
        <div class="news-date">12 Feb 2026</div>
        <h3>Pantai Termodern Lembata Dibuka untuk Umum</h3>
        <p>Pantai baru dengan fasilitas lengkap kini siap menyambut para wisatawan untuk menikmati keindahan alam Lembata.</p>
        <a href="#" class="news-link">Baca Selengkapnya →</a>
      </article>

      <article class="news-card">
        <div class="news-date">10 Feb 2026</div>
        <h3>Festival Budaya Lembata Diselenggarakan Bulan Depan</h3>
        <p>Rayakan kekayaan budaya lokal dengan pertunjukan tradisional, kuliner, dan kerajinan tangan dari masyarakat setempat.</p>
        <a href="#" class="news-link">Baca Selengkapnya →</a>
      </article>

      <article class="news-card">
        <div class="news-date">08 Feb 2026</div>
        <h3>Program Konservasi Laut Dimulai di Kepulauan Lembata</h3>
        <p>Pemerintah meluncurkan program pelestarian terumbu karang dan kehidupan laut untuk menjaga ekosistem yang masih asri.</p>
        <a href="#" class="news-link">Baca Selengkapnya →</a>
      </article>
    </div>
  </div>
</section>

<!-- Tentang Lembata - Row 1: Text Kiri, Gambar Kanan -->
<section id="tentang" class="section-about section-hero-bg">
  <div class="about-row about-row-1">
    <!-- Text di Kiri -->
    <div class="about-text about-text-left">
      <h2>Welcome To Lembata</h2>
      <p>
        Kabupaten Lembata menyimpan kekayaan wisata bahari, alam,
        dan budaya yang autentik. Dari pantai eksotis, perbukitan,
        hingga tradisi lokal yang unik, Lembata menawarkan pengalaman
        wisata yang tenang, alami, dan berkelas.
      </p>
    </div>
    <!-- Gambar di Kanan -->
    <div class="about-img">
      <img src="/img/peta.jpg" alt="Peta Lembata">
    </div>
  </div>

  <!-- Row 2: Gambar Kiri, Text Kanan -->
  <div class="about-row about-row-2">
    <!-- Gambar di Kiri -->
    <div class="about-img">
      <img src="/img/peta.jpg" alt="Peta Lembata">
    </div>
    <!-- Text di Kanan -->
    <div class="about-text about-text-right">
      <h2>Lembata At a Glance</h2>
      <p>
        Pulau Lembata terletak di ujung timur Indonesia dengan penduduk yang ramah
        dan budaya yang kaya. Nikmati keindahan alam yang masih asri, air laut yang jernih,
        dan petualangan yang tak terlupakan di destinasi wisata tersembunyi ini.
      </p>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer id="kontak">
  <div class="footer-grid">
    <div>
      <h3>Portal Pariwisata Lembata</h3>
      <p>Media resmi informasi pariwisata Kabupaten Lembata.</p>
    </div>
    <div>
      <h3>Kontak</h3>
      <p>Email: pariwisata@lembata.go.id<br>
      Telepon: (0383) XXXXX</p>
    </div>
    <div>
      <h3>Alamat</h3>
      <p>Dinas Pariwisata Kabupaten Lembata<br>
      Nusa Tenggara Timur</p>
    </div>
  </div>
</footer>
@endsection
