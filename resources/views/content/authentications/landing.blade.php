@extends('layouts.landing-layout.app')

@section('title', 'DIMENSI EVO HAIR STUDIO')

@section('content')
  @php
    $img = fn($file) => asset('assets/landing/' . $file);
    $maps =
        'https://www.google.com/maps/search/?api=1&query=' .
        urlencode('Dimensi Evo Hair Studio, Jl. Pembangunan, Limbungan Baru, Rumbai, Pekanbaru');
  @endphp

  <header class="lp-header">
    <a href="#home"><img class="lp-logo" src="{{ $img('logo-black.png') }}" alt="Dimensi Evo Hair Studio"></a>
    <div class="lp-header__actions">
      <a class="lp-link" href="{{ route('auth-register-basic') }}">Daftar</a>
      <a class="lp-btn lp-btn--black" href="{{ route('login') }}">Login <span aria-hidden="true">↗</span></a>
    </div>
  </header>

  <main>
    <section class="lp-hero" id="home">
      <img class="lp-deco lp-deco--scissor" src="{{ $img('scissor.png') }}" alt="">
      <img class="lp-deco lp-deco--emoji" src="{{ $img('emoji.png') }}" alt="">
      <span class="lp-sticker lp-sticker--orange" aria-hidden="true">Precision</span>
      <span class="lp-sticker lp-sticker--purple" aria-hidden="true">Fresh Look</span>

      <span class="lp-badge">Gak Perlu Ragu Kalau Pilih Tempat Cukur</span>
      <h1 class="lp-display">Trust your<br>haircut on Dimensi</h1>
      <p class="lp-lead">Your style, our passion. Experience professional haircuts and personalized grooming that bring
        out the best version of you.</p>
      <div class="lp-actions">
        <a class="lp-btn lp-btn--black" href="{{ route('login') }}">Book Now</a>
        <a class="lp-btn lp-btn--outline" href="#tentang">Profile</a>
      </div>

      <dl class="lp-stats">
        <div>
          <dt>5.0</dt>
          <dd>Rating</dd>
        </div>
        <div>
          <dt>500+</dt>
          <dd>Customers</dd>
        </div>
        <div>
          <dt>Expert</dt>
          <dd>Barber</dd>
        </div>
      </dl>
    </section>

    <section class="lp-why" id="tentang">
      <img class="lp-why__photo" src="{{ $img('why.png') }}" alt="Barberman sedang memotong rambut pelanggan">
      <div>
        <h2 class="lp-title">Harus Memilih Dimensi?</h2>
        <span class="lp-sticker lp-sticker--green">Kenapa ?</span>
        <p>Kami percaya setiap orang punya gaya tersendiri. Di Dimensi Hair Studio, kami menghadirkan potongan rambut
          berkualitas, pelayanan profesional, dan pengalaman cukur yang nyaman untuk membuat penampilanmu semakin percaya
          diri.</p>
      </div>
    </section>

    <section class="lp-team lp-dark" id="barberman">
      <img class="lp-ribbon lp-ribbon--team" src="{{ $img('ribbon-team.svg') }}" alt="">
      <h2 class="lp-subtitle">Meet Our<br>Barberman</h2>
      <input class="lp-search" type="search" id="searchBarberman" placeholder="Cari nama barberman..."
        aria-label="Cari nama barberman">

      <div class="lp-carousel">
        <button type="button" class="lp-arrow" data-dir="-1" aria-label="Barberman sebelumnya">‹</button>
        <div class="lp-track" id="barberTrack">
          @foreach ($pegawai as $barberman)
            <x-landing.barber-card :barber="$barberman" :href="route('login')" />
          @endforeach
        </div>
        <button type="button" class="lp-arrow" data-dir="1" aria-label="Barberman berikutnya">›</button>
      </div>

      <div class="lp-dots" id="barberDots"></div>
      <p id="noBarberman" class="lp-empty" @if ($pegawai->isNotEmpty()) hidden @endif>Barberman tidak ditemukan.</p>
    </section>

    <section class="lp-location lp-dark" id="lokasi">
      <img class="lp-ribbon lp-ribbon--location" src="{{ $img('ribbon-location.svg') }}" alt="">
      <div class="lp-location__top">
        <div>
          <span class="lp-badge">FIND OUR LOCATION</span>
          <h2 class="lp-title">Visit Our Studio.</h2>
          <p>Kami siap memberikan pengalaman potong rambut terbaik. Kunjungi DIMENSI EVO HAIR STUDIO dan temukan gaya
            terbaikmu bersama kami.</p>
        </div>
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.62733097651!2d101.43485737549612!3d0.5606184636031888!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31d5ad1c13466c91%3A0x23e734df1ad85f0!2sDimensi.evo%20Hair%20Studio!5e0!3m2!1sen!2sid!4v1798091386977!5m2!1sen!2sid"
          width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
          referrerpolicy="strict-origin-when-cross-origin"></iframe>
      </div>
      <div class="lp-info">
        <div>
          <h3>ALAMAT STUDIO</h3>
          <p>Jl. Pembangunan, Limbungan Baru, Rumbai, Kota Pekanbaru, Riau 28266</p>
        </div>
        <div>
          <h3>JAM OPERASIONAL</h3>
          <p>Setiap Hari · 09.00 - 22.00 WIB</p>
        </div>
      </div>
    </section>

    <section class="lp-cta lp-dark">
      <img class="lp-ribbon lp-ribbon--cta" src="{{ $img('ribbon-cta.svg') }}" alt="">
      <span class="lp-badge">YOUR NEXT LOOK STARTS HERE</span>
      <h2 class="lp-display">Ready for a<br><span>Fresh Look ?</span></h2>
      <p class="lp-lead">Penampilan terbaikmu dimulai dari satu langkah kecil. Pilih barberman favoritmu dan jadwalkan
        kunjunganmu sekarang.</p>
      <a class="lp-btn lp-btn--green" href="{{ route('login') }}">Book now</a>
    </section>
  </main>

  <footer class="lp-footer lp-dark" id="kontak">
    <div>
      <img class="lp-logo" src="{{ $img('logo-white.png') }}" alt="Dimensi Evo Hair Studio">
      <p>Professional Barbershop Experience<br>Look good. Feel confident.</p>
      <p>© {{ date('Y') }}. All Rights Reserved.</p>
    </div>
    <address>
      <strong>Contact Us</strong>
      <a href="{{ $maps }}" target="_blank" rel="noopener">Jl. Pembangunan, Limbungan Baru, Rumbai, Kota
        Pekanbaru, Riau 28266</a>
      <a href="https://wa.me/6285374338260" target="_blank" rel="noopener">WhatsApp: +62 853-7433-8260</a>
      <a href="https://instagram.com/dimensi.evohairstudio" target="_blank" rel="noopener">Instagram:
        dimensi.evohairstudio</a>
    </address>
  </footer>

  <nav class="lp-nav" aria-label="Navigasi halaman">
    <a href="#home">Home</a>
    <a href="#tentang">Profile</a>
    <a href="#barberman">Barberman</a>
    <a href="#lokasi">Alamat</a>
  </nav>
@endsection
