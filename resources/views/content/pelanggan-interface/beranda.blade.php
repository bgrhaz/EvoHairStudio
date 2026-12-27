@extends('layouts.pelanggan-layout.app')

@section('title', 'DIMENSI EVO HAIR STUDIO')

@section('content')

  <div class="user-home">

    <section class="reservasi-section">

      @if ($reservasi->isNotEmpty())
        <div class="alert-reservasi p-2">
          <div class="alert-reservasi-header p-2">
            <div>
              <h5>Anda Memiliki Jadwal Reservasi!</h5>
              <p>
                Anda memiliki {{ $reservasi->count() }} jadwal
                reservasi di Dimensi Evo Hair Studio.
              </p>
            </div>
          </div>

          <div class="list-reservasi">
            <div class="header-reservasi">
              <span>Nomor Antrian</span>
              <span>Tanggal Reservasi</span>
              <span>Jadwal</span>
            </div>
            @foreach ($reservasi as $jadwal)
              <div class="item-reservasi">
                <span>
                  <strong>{{ $jadwal->kode_reservasi }}</strong>
                </span>

                <span>
                  {{ \Carbon\Carbon::parse($jadwal->tanggal_reservasi)->translatedFormat('d F Y') }}
                </span>

                <span>
                  {{ substr($jadwal->jam_mulai, 0, 5) }}
                  - {{ substr($jadwal->jam_selesai, 0, 5) }}
                </span>
              </div>
            @endforeach
          </div>
        </div>
      @endif

    </section>

    {{-- HERO SECTION --}}
    <section class="hero-section" id="home">

      <div class="hero-content">

        <div class="hero-left">

          {{-- <span class="hero-tag">
            ✦ GOOD HAIR, GOOD MOOD
          </span> --}}

          <h1>
            TRUST YOUR<br>
            STYLE ON<br>
            <span>DIMENSI.</span>
          </h1>

          <p class="hero-description">
            Your style, our passion. Temukan gaya rambut terbaikmu
            bersama barberman profesional DIMENSI EVO HAIR STUDIO.
          </p>

          <div class="hero-actions">
            <a href="#barberman" class="btn-black">
              Pilih Barberman <span>↗</span>
            </a>

            <a href="#tentang" class="btn-outline">
              Tentang Kami
            </a>
          </div>

          <div class="hero-stats">
            <div>
              <h3>09.00</h3>
              <p>Waktu Buka</p>
            </div>

            <div>
              <h3>22.00</h3>
              <p>Waktu Tutup</p>
            </div>

            <div>
              <h3>SETIAP HARI</h3>
              <p>Buka Setiap Hari</p>
            </div>
          </div>

        </div>

        <div class="hero-right">

          <div class="hero-image-wrapper">
            <img src="{{ asset('assets/json/img/barbershop.png') }}" alt="DIMENSI EVO HAIR STUDIO" class="hero-image">

            <div class="hero-image-label">
              <span>DIMENSI EVO HAIR STUDIO</span>
              <strong>Look Good. Feel Confident.</strong>
            </div>
          </div>

          <div class="hero-decoration">D</div>

        </div>

      </div>

    </section>


    {{-- BARBERMAN SECTION --}}
    <section class="barber-section" id="barberman">

      <div class="barber-heading">

        <div>
          <span class="section-label">
            TIM PROFESSIONAL KAMI
          </span>

          <h2>
            Temukan <span>Barbermanmu.</span>
          </h2>

          <p>
            Pilih barberman favoritmu dan dapatkan
            pengalaman potong rambut terbaik.
          </p>
        </div>

        <div class="search-box">
          <i class="ri-search-line"></i>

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

                <a href="{{ route('HalamanReservasi', $barberman->id_pegawai) }}" class="reserve-btn">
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


    {{-- ABOUT SECTION --}}
    <section class="about-section" id="tentang">

      <div class="about-visual">

        <div id="imageCarousel" class="carousel slide carousel-custom" data-bs-ride="carousel" data-bs-interval="3000">

          <div class="carousel-indicators">

            <button type="button" data-bs-target="#imageCarousel" data-bs-slide-to="0" class="active">
            </button>

            <button type="button" data-bs-target="#imageCarousel" data-bs-slide-to="1">
            </button>

            <button type="button" data-bs-target="#imageCarousel" data-bs-slide-to="2">
            </button>

          </div>

          <div class="carousel-inner">

            <div class="carousel-item active">
              <img src="{{ asset('assets/json/img/barbershop.png') }}" alt="DIMENSI EVO Gallery">
            </div>

            <div class="carousel-item">
              <img src="{{ asset('assets/json/img/barbershop.png') }}" alt="DIMENSI EVO Gallery">
            </div>

            <div class="carousel-item">
              <img src="{{ asset('assets/json/img/barbershop.png') }}" alt="DIMENSI EVO Gallery">
            </div>

          </div>

          <button class="carousel-control-prev" type="button" data-bs-target="#imageCarousel" data-bs-slide="prev">

            <span class="carousel-control-prev-icon"></span>
          </button>

          <button class="carousel-control-next" type="button" data-bs-target="#imageCarousel" data-bs-slide="next">

            <span class="carousel-control-next-icon"></span>
          </button>

        </div>

        <div class="about-experience">
          <span>THE ART OF</span>
          <strong>GROOMING.</strong>
        </div>

      </div>


      <div class="about-text">

        <span class="section-label">
          TENTANG DIMENSI EVO
        </span>

        <h2>
          Cerita di Balik <span>Gaya.</span>
        </h2>

        <p>
          Kami percaya bahwa setiap orang memiliki karakter,
          gaya, dan keunikan tersendiri yang layak untuk ditampilkan.
          Di DIMENSI EVO HAIR STUDIO, kami hadir untuk membantu
          setiap pelanggan menemukan penampilan terbaik melalui
          potongan rambut berkualitas, pelayanan profesional,
          serta perhatian terhadap setiap detail.
        </p>

        <p>
          Dengan mengutamakan kenyamanan, kebersihan, dan kepuasan
          pelanggan, kami berkomitmen memberikan pengalaman cukur
          yang menyenangkan dalam suasana yang nyaman.
        </p>

        <p>
          Bagi kami, mencukur rambut bukan sekadar mengubah
          penampilan, tetapi juga tentang membangun rasa percaya
          diri dan memberikan pengalaman terbaik.
        </p>

        <a href="#lokasi" class="about-link">
          Kunjungi Studio Kami <span>↗</span>
        </a>

      </div>

    </section>


    {{-- LOCATION SECTION --}}
    <section class="location-section" id="lokasi">

      <div class="location-content">

        <div class="location-text">

          <span class="section-label">
            TEMUKAN LOKASI KAMI
          </span>

          <h2 class="text-dark">
            Kunjungi <span>Studio</span> Kami.
          </h2>

          <p>
            Kami siap memberikan pengalaman potong rambut terbaik.
            Kunjungi DIMENSI EVO HAIR STUDIO dan temukan gaya
            terbaikmu bersama kami.
          </p>

          <div class="location-detail">

            <div class="location-item">
              <span class="location-icon">
                <i class="fa-solid fa-location-dot"></i>
              </span>

              <div>
                <strong>ALAMAT STUDIO</strong>
                <p>
                  Jl. Pembangunan, Limbungan Baru,
                  Rumbai, Kota Pekanbaru, Riau 28266
                </p>
              </div>
            </div>

            <div class="location-item">
              <span class="location-icon">
                <i class="fa-regular fa-clock"></i>
              </span>

              <div>
                <strong>JAM OPERASIONAL</strong>
                <p>Setiap Hari · 09.00 – 22.00 WIB</p>
              </div>
            </div>

          </div>

        </div>


        <div class="location-map">

          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.627330976509!2d101.43485737447413!3d0.5606184636052962!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31d5ad1c13466c91%3A0x23e734df1ad85f0!2sDimensi.evo%20Hair%20Studio!5e0!3m2!1sen!2sid!4v1795515779656!5m2!1sen!2sid"
            loading="lazy" allowfullscreen referrerpolicy="strict-origin-when-cross-origin">
          </iframe>

        </div>

      </div>

    </section>


    {{-- CALL TO ACTION --}}
    <section class="cta-section">

      <span class="section-label">
        PENAMPILAN ANDA SELANJUTNYA DIMULAI DARI SINI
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
        Pilih Barberman ↗
      </a>

    </section>

  </div>


  {{-- SEARCH BARBERMAN --}}
  <script>
    document.addEventListener('DOMContentLoaded', function() {

      const search = document.getElementById('searchBarberman');
      const cards = document.querySelectorAll('.card-barberman');
      const noResult = document.getElementById('noBarberman');

      if (!search) return;

      search.addEventListener('input', function() {

        const keyword = this.value.toLowerCase().trim();
        let jumlahDitemukan = 0;

        cards.forEach(card => {

          const nama = card.dataset.nama || '';

          const ditemukan = nama.includes(keyword);

          card.style.display = ditemukan ? '' : 'none';

          if (ditemukan) {
            jumlahDitemukan++;
          }

        });

        noResult.style.display =
          jumlahDitemukan === 0 ? 'block' : 'none';

      });

    });
  </script>

@endsection
