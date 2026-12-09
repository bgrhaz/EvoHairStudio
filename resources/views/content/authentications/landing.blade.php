@extends('layouts.landing-layout.app')

@section('title', 'DIMENSI EVO HAIR STUDIO')

@section('content')

  <div class="user-home">

    {{-- HERO SECTION --}}
    <section class="hero-section" id="home">

      <div class="hero-content">

        <div class="hero-left">

          {{-- <span class="hero-tag">
            ✦ PREMIUM BARBERSHOP EXPERIENCE
          </span> --}}

          <h1>
            YOUR STYLE.<br>
            YOUR <span>DIMENSI.</span>
          </h1>

          <p class="hero-description">
            Lebih dari sekadar potong rambut.
            Temukan gaya terbaikmu bersama barberman
            profesional dari DIMENSI EVO HAIR STUDIO.
          </p>

          <div class="hero-actions">
            <a href="#barberman" class="btn-black">
              Reservasi Sekarang <span>↗</span>
            </a>

            <a href="#tentang" class="btn-outline">
              Tentang Kami
            </a>
          </div>

          <div class="hero-stats">

            <div>
              <h3 class="text-dark">5.0<span>★</span></h3>
              <p>Customer Rating</p>
            </div>

            <div>
              <h3 class="text-dark">500+</h3>
              <p>Happy Customers</p>
            </div>

            <div>
              <h3 class="text-dark">PRO</h3>
              <p>Professional Barber</p>
            </div>

          </div>

        </div>

        <div class="hero-right">

          <div class="hero-image-wrapper">

            <img src="{{ asset('assets/json/img/barbershop.png') }}" alt="DIMENSI EVO Hair Studio" class="hero-image">

            <div class="hero-image-label">
              <span>EST. DIMENSI EVO</span>
              <strong>Look Good. Feel Confident.</strong>
            </div>

          </div>

          <div class="hero-decoration">
            D
          </div>

        </div>

      </div>

      <div class="hero-bottom">
        <span>SCROLL TO EXPLORE</span>
        <span>↓</span>
      </div>

    </section>


    {{-- ABOUT SECTION --}}
    <section class="about-section" id="tentang">

      <div class="about-visual">

        <div class="about-image-main">
          <img src="{{ asset('assets/json/img/barbershop.png') }}" alt="Interior DIMENSI EVO">
        </div>

        <div class="about-experience">
          <span>THE ART OF</span>
          <strong>GROOMING.</strong>
        </div>

      </div>

      <div class="about-text">

        <span class="section-label">
          ABOUT DIMENSI EVO
        </span>

        <h2>
          Cerita di Balik <span>Gaya.</span>
        </h2>

        <p>
          Kami percaya bahwa setiap orang memiliki karakter,
          gaya, dan keunikan tersendiri yang layak untuk ditampilkan.
        </p>

        <p>
          Di DIMENSI EVO HAIR STUDIO, kami hadir untuk membantu
          setiap pelanggan menemukan penampilan terbaik melalui
          potongan rambut berkualitas, pelayanan profesional,
          serta perhatian terhadap setiap detail.
        </p>

        <p>
          Bagi kami, mencukur rambut bukan sekadar mengubah
          penampilan, tetapi juga tentang membangun rasa percaya
          diri dan memberikan pengalaman terbaik.
        </p>

        <div class="about-information">

          <div>
            <span>LOCATION</span>
            <strong>Rumbai, Pekanbaru</strong>
          </div>

          <div>
            <span>OPENING HOURS</span>
            <strong>09.00 - 22.00 WIB</strong>
          </div>

        </div>

        <a href="#barberman" class="about-link">
          Temukan Barberman <span>↗</span>
        </a>

      </div>

    </section>


    {{-- BARBERMAN SECTION --}}
    <section class="barber-section" id="barberman">

      <div class="barber-heading">

        <div>
          <span class="section-label">
            OUR PROFESSIONAL TEAM
          </span>

          <h2>
            Meet Your <span>Barberman.</span>
          </h2>

          <p>
            Temukan barberman pilihanmu dan dapatkan
            pengalaman potong rambut terbaik.
          </p>
        </div>

        <div class="search-box">
          <span>⌕</span>
          <input type="text" id="searchBarberman" placeholder="Cari nama barberman...">
        </div>

      </div>


      <div class="row g-4 justify-content-start barber-list">


        @foreach ($pegawai as $barberman)
          <div class="col-12 col-sm-6 col-lg-4 col-xl-3 card-barberman"
            data-nama="{{ strtolower($barberman->nama_pegawai) }}">

            <div class="barber-card">

              {{-- FOTO BARBERMAN --}}
              <div class="barber-image-wrapper">

                <img
                  src="{{ $barberman->foto
                      ? asset('storage/' . $barberman->foto)
                      : 'https://i.pinimg.com/originals/75/4d/35/754d3502a5b2bd7007e4eef9fc8fac25.jpg' }}"
                  alt="Foto {{ $barberman->nama_pegawai }}" class="barber-photo">

                <span class="status-badge">
                  <span></span>
                  Aktif
                </span>

              </div>

              {{-- INFORMASI BARBERMAN --}}
              <div class="barber-info">

                <span class="barber-role">PROFESSIONAL BARBER</span>

                <h4>{{ $barberman->nama_pegawai }}</h4>

                <p class="barber-description">
                  Profesional dalam memberikan pelayanan
                  potong rambut terbaik.
                </p>

                <a href="{{ route('login') }}" class="reserve-btn">
                  <span>Ajukan Reservasi</span>
                  <i class="ri-arrow-right-up-line"></i>
                </a>

              </div>

            </div>

          </div>
        @endforeach


      </div>

      <p id="noBarberman" class="no-result" style="display:none">
        Barberman tidak ditemukan.
      </p>

    </section>


    {{-- CALL TO ACTION --}}
    <section class="cta-section">

      <span class="section-label">
        YOUR NEXT LOOK STARTS HERE
      </span>

      <h2>
        READY FOR A<br>
        <span>FRESH LOOK?</span>
      </h2>

      <p>
        Penampilan terbaikmu dimulai dari satu langkah kecil.
        Pilih barberman favoritmu dan jadwalkan kunjunganmu sekarang.
      </p>

      <a href="#barberman" class="btn-white">
        Book Your Appointment ↗
      </a>

    </section>


    {{-- FOOTER --}}
    <footer class="landing-footer" id="kontak">

      <div class="footer-top">

        <div>
          <h3>DIMENSI EVO</h3>
          <p>Look Good. Feel Confident.</p>
        </div>

        <div class="footer-description">
          Premium haircut experience.<br>
          Made for your own dimension.
        </div>

      </div>

      <div class="footer-bottom">
        <span>© 2026 DIMENSI EVO HAIR STUDIO</span>
        <span>RUMBAI, PEKANBARU</span>
      </div>

    </footer>

  </div>


  {{-- SEARCH BARBERMAN --}}
  <script>
    const search = document.getElementById('searchBarberman');
    const cards = document.querySelectorAll('.card-barberman');
    const noResult = document.getElementById('noBarberman');

    search.addEventListener('input', function() {

      const keyword = this.value.toLowerCase().trim();
      let jumlahDitemukan = 0;

      cards.forEach(card => {

        const nama = card.dataset.nama;

        if (nama.includes(keyword)) {
          card.style.display = '';
          jumlahDitemukan++;
        } else {
          card.style.display = 'none';
        }

      });

      noResult.style.display =
        jumlahDitemukan === 0 ? 'block' : 'none';

    });
  </script>

@endsection
