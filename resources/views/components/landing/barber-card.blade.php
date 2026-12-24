@props(['barber', 'href'])

<article class="lp-card card-barberman" data-nama="{{ strtolower($barber->nama_pegawai) }}">
  <img class="lp-card__photo"
    src="{{ $barber->foto ? asset('storage/' . $barber->foto) : asset('assets/json/img/barbershop.png') }}"
    alt="Foto {{ $barber->nama_pegawai }}" loading="lazy">
  <h3>{{ $barber->nama_pegawai }}</h3>
  <p>Barberman</p>
  <a class="lp-btn lp-btn--white" href="{{ $href }}">Booking <span aria-hidden="true">↗</span></a>
</article>
