
@extends('layouts.pelanggan-layout.app')

@section('title', 'Ajukan Reservasi')

@section('content')

<div class="reservasi-page">

    <!-- HEADER -->
    <div class="reservasi-header">
        <div>
            <span class="reservasi-eyebrow">DIMENSI EVO HAIR STUDIO</span>
            <h2>Form Pengajuan Reservasi</h2>
            <p>Temukan gaya terbaikmu bersama barberman pilihan.</p>
        </div>

        <a href="{{ route('halamanPelanggan') }}" class="back-home-btn">
            <i class="ri-arrow-left-line"></i>
            Kembali
        </a>
    </div>

    <!-- FORM AREA -->
    <div class="row g-4">

        <!-- PROFIL BARBERMAN -->
        <div class="col-12 col-lg-4">
            <div class="barber-profile-card">

                <div class="profile-image-wrapper">
                    <img
                        src="{{ $foto?->foto
                            ? asset('storage/' . $foto->foto)
                            : 'https://i.pinimg.com/originals/75/4d/35/754d3502a5b2bd7007e4eef9fc8fac25.jpg' }}"
                        alt="Foto {{ $barberman->nama_pegawai }}"
                        class="reservation-barber-photo">

                    <span class="profile-status">
                        <span></span> Aktif
                    </span>
                </div>

                <div class="profile-information">

                    <span class="barber-role">PROFESSIONAL BARBER</span>

                    <h3>{{ $barberman->nama_pegawai }}</h3>

                    <p class="profile-subtitle">
                        Barberman DIMENSI EVO HAIR STUDIO
                    </p>

                    <div class="profile-divider"></div>

                    <div class="profile-description">

                        <div>
                            <i class="ri-scissors-line"></i>
                            <span>Pelayanan potong rambut profesional.</span>
                        </div>

                        <div>
                            <i class="ri-user-star-line"></i>
                            <span>Memahami berbagai gaya rambut.</span>
                        </div>

                        <div>
                            <i class="ri-award-line"></i>
                            <span>Mengutamakan kepuasan pelanggan.</span>
                        </div>

                    </div>

                </div>

            </div>
        </div>

        <!-- FORM RESERVASI -->
        <div class="col-12 col-lg-8">

            <div class="reservation-form-card">

                <div class="reservation-form-header">
                    <div>
                        <span class="form-eyebrow">BOOKING INFORMATION</span>
                        <h3>Detail Reservasi</h3>
                        <p>Lengkapi informasi berikut untuk mengajukan reservasi.</p>
                    </div>

                    <div class="form-header-icon">
                        <i class="ri-calendar-check-line"></i>
                    </div>
                </div>

                <div class="reservation-form-body">

                    <form action="{{ route('AjukanReservasi') }}" method="POST">
                        @csrf

                        <input type="hidden" name="id_pegawai"
                            value="{{ $barberman->id_pegawai }}">

                        <input type="hidden" name="user_id"
                            value="{{ Auth::user()->user_id }}">

                        <!-- NAMA PELANGGAN -->
                        <div class="form-group-reservasi">
                            <label for="namaPelanggan">
                                Nama Pelanggan
                            </label>

                            <div class="input-wrapper">
                                <i class="ri-user-line"></i>

                                <input
                                    type="text"
                                    id="namaPelanggan"
                                    name="nama_pelanggan"
                                    class="reservasi-input"
                                    value="{{ Auth::user()->namaLengkap ?? '' }}"
                                    placeholder="Nama lengkap"
                                    readonly>
                            </div>
                        </div>

                        <!-- PAKET LAYANAN -->
                        <div class="form-group-reservasi">
                            <label for="paketLayanan">
                                Pilih Paket Layanan
                            </label>

                            <div class="input-wrapper">
                                <i class="ri-scissors-2-line"></i>

                                <select
                                    class="reservasi-input"
                                    id="paketLayanan"
                                    name="id_layanan"
                                    required>

                                    <option value="" selected disabled>
                                        -- Pilih Paket Layanan --
                                    </option>

                                    @foreach ($layanan as $pilihan)
                                        <option value="{{ $pilihan->id_layanan }}">
                                            {{ $pilihan->nama_layanan }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>
                        </div>

                        <!-- TANGGAL RESERVASI -->
                        <div class="form-group-reservasi">
                            <label for="tanggal_reservasi">
                                Pilih Tanggal Reservasi
                            </label>

                            <div class="input-wrapper">
                                <i class="ri-calendar-line"></i>

                                <input
                                    type="date"
                                    name="tanggal_reservasi"
                                    id="tanggal_reservasi"
                                    class="reservasi-input"
                                    min="{{ date('Y-m-d') }}"
                                    value="{{ date('Y-m-d') }}"
                                    required>
                            </div>
                        </div>

                        <!-- PILIH JAM -->
                        <div class="schedule-section">

                            <div class="schedule-heading">
                                <div>
                                    <h5>Pilih Jam Reservasi</h5>
                                    <p>Silakan pilih salah satu waktu yang tersedia.</p>
                                </div>

                                <span class="schedule-live">
                                    <span></span> Jadwal
                                </span>
                            </div>

                            <!-- KETERANGAN -->
                            <div class="schedule-legend">
                                <span>
                                    <i class="legend-available"></i>
                                    Tersedia
                                </span>

                                <span>
                                    <i class="legend-selected"></i>
                                    Dipilih
                                </span>

                                <span>
                                    <i class="legend-booked"></i>
                                    Tidak tersedia
                                </span>
                            </div>

                            <div class="row g-2">

                                @foreach ($jadwal as $jam)

                                    <div class="col-6 col-sm-4 col-xl-3 time-slot">

                                        @if ($jam->id_jadwal)

                                            <input
                                                type="radio"
                                                class="btn-check"
                                                name="id_jadwal"
                                                id="jadwal-{{ $loop->index }}"
                                                value="{{ $jam->id_jadwal }}"
                                                data-jadwal="{{ $jam->id_jadwal }}"
                                                data-barber-available="1"
                                                required>

                                            <label
                                                class="time-slot-label"
                                                id="label-jadwal-{{ $loop->index }}"
                                                for="jadwal-{{ $loop->index }}">

                                                <i class="ri-time-line"></i>
                                                {{ $jam->jam }}

                                            </label>

                                        @else

                                            <input
                                                type="radio"
                                                class="btn-check"
                                                name="id_jadwal"
                                                id="jadwal-{{ $loop->index }}"
                                                value=""
                                                data-jadwal=""
                                                data-barber-available="0"
                                                disabled>

                                            <label
                                                class="time-slot-label unavailable"
                                                id="label-jadwal-{{ $loop->index }}"
                                                for="jadwal-{{ $loop->index }}">

                                                <i class="ri-time-line"></i>
                                                {{ $jam->jam }}

                                            </label>

                                        @endif

                                    </div>

                                @endforeach

                            </div>

                        </div>

                        <!-- TOMBOL AKSI -->
                        <div class="reservation-actions">

                            <div id="btnBatal">
                                <a href="{{ route('halamanPelanggan') }}"
                                    class="btn-cancel-reservasi">
                                    Batal
                                </a>
                            </div>

                            <button
                                type="submit"
                                class="btn-submit-reservasi"
                                id="btnReservasi">

                                <i class="ri-check-line"></i>
                                Ajukan Reservasi

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

    <!-- PORTOFOLIO DAN SERTIFIKAT -->
    <section class="reservation-gallery">

        <div class="gallery-header">
            <div>
                <span class="form-eyebrow">BARBERMAN ACHIEVEMENT</span>
                <h3>Portofolio & Sertifikat</h3>
                <p>Lihat hasil karya dan pencapaian barberman kami.</p>
            </div>
        </div>

        <!-- NAVIGASI TAB -->
        <ul class="nav nav-tabs reservation-tabs"
            id="myTab"
            role="tablist">

            <li class="nav-item" role="presentation">

                <button
                    class="nav-link active"
                    id="home-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#home-pane"
                    type="button"
                    role="tab"
                    aria-controls="home-pane"
                    aria-selected="true">

                    <i class="ri-image-line"></i>
                    Portofolio

                </button>

            </li>

            <li class="nav-item" role="presentation">

                <button
                    class="nav-link"
                    id="profile-tab"
                    data-bs-toggle="tab"
                    data-bs-target="#profile-pane"
                    type="button"
                    role="tab"
                    aria-controls="profile-pane"
                    aria-selected="false">

                    <i class="ri-award-line"></i>
                    Sertifikat

                </button>

            </li>

        </ul>

        <!-- ISI TAB -->
        <div class="tab-content reservation-tab-content"
            id="myTabContent">

            <!-- PORTOFOLIO -->
            <div
                class="tab-pane fade show active"
                id="home-pane"
                role="tabpanel"
                aria-labelledby="home-tab"
                tabindex="0">

                <div class="row g-4">

                    @forelse ($Portofolio as $portofolio)

                        <div class="col-12 col-sm-6 col-lg-4">

                            <div class="portfolio-card">

                                <div class="portfolio-image-wrapper">

                                    <img
                                        src="{{ $portofolio?->foto
                                            ? asset('storage/' . $portofolio->foto)
                                            : '' }}"
                                        alt="{{ $portofolio->judul }}"
                                        class="portfolio-image">

                                </div>

                                <div class="portfolio-info">

                                    <h5>{{ $portofolio->judul }}</h5>

                                    <p>{{ $portofolio->deskripsi }}</p>

                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="col-12">
                            <div class="gallery-empty">
                                <i class="ri-image-line"></i>
                                <h5>Belum Ada Portofolio</h5>
                                <p>Portofolio barberman belum tersedia.</p>
                            </div>
                        </div>

                    @endforelse

                </div>

            </div>

            <!-- SERTIFIKAT -->
            <div
                class="tab-pane fade"
                id="profile-pane"
                role="tabpanel"
                aria-labelledby="profile-tab"
                tabindex="0">

                <div class="row g-4">

                    @forelse ($Sertifikat as $sertifikat)

                        <div class="col-12 col-sm-6 col-lg-4">

                            <div class="portfolio-card certificate-card">

                                <div class="portfolio-image-wrapper">

                                    <img
                                        src="{{ $sertifikat?->foto
                                            ? asset('storage/' . $sertifikat->foto)
                                            : '' }}"
                                        alt="{{ $sertifikat->judul }}"
                                        class="certificate-image">

                                </div>

                                <div class="portfolio-info">

                                    <h5>{{ $sertifikat->judul }}</h5>

                                    <p>{{ $sertifikat->deskripsi }}</p>

                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="col-12">
                            <div class="gallery-empty">
                                <i class="ri-award-line"></i>
                                <h5>Belum Ada Sertifikat</h5>
                                <p>Sertifikat barberman belum tersedia.</p>
                            </div>
                        </div>

                    @endforelse

                </div>

            </div>

        </div>

    </section>

</div>

<script>

document.addEventListener('DOMContentLoaded', function() {

    const tanggalInput = document.getElementById('tanggal_reservasi');
    const tanggalDiblokir = @json($tanggal_libur);

    const btnReservasi = document.getElementById('btnReservasi');
    const btnBatal = document.getElementById('btnBatal');

    // VALIDASI TANGGAL LIBUR

    function cekTanggalLibur() {

        if (tanggalDiblokir.includes(tanggalInput.value)) {

            let tanggalLibur = tanggalInput.value;

            tanggalInput.value = '';

            btnReservasi.disabled = true;
            btnReservasi.textContent = `Studio libur pada tanggal ${tanggalLibur}`;

            btnReservasi.classList.remove('btn-submit-reservasi');
            btnReservasi.classList.add('reserve-btn-danger');

            btnBatal.classList.add('d-none');

        } else {

            btnReservasi.disabled = false;

            btnReservasi.innerHTML =
                '<i class="ri-check-line"></i> Ajukan Reservasi';

            btnReservasi.classList.remove('reserve-btn-danger');
            btnReservasi.classList.add('btn-submit-reservasi');

            btnBatal.classList.remove('d-none');

        }

    }

    tanggalInput.addEventListener('change', cekTanggalLibur);

    // URL CEK JADWAL BARBERMAN

    const urlCekJadwal = @json(route('reservasi.cekJadwal', [
        'id' => $barberman->getKey(),
    ]));


    // FUNGSI CEK JADWAL

    function cekJadwal() {

        const tanggal = tanggalInput.value;

        if (!tanggal) return;

        fetch(urlCekJadwal + '?tanggal_reservasi=' + encodeURIComponent(tanggal))

            .then(response => {

                if (!response.ok) {
                    throw new Error('Gagal mengambil data jadwal');
                }

                return response.json();

            })

            .then(data => {

                const waktuTerpakai = data.map(Number);

                document.querySelectorAll(
                    '[data-barber-available="1"]'
                ).forEach(input => {

                    const idJadwal = Number(input.dataset.jadwal);

                    const label = document.getElementById(
                        'label-' + input.id
                    );

                    const sudahDipesan = waktuTerpakai.includes(idJadwal);

                    if (sudahDipesan) {

                        input.disabled = true;
                        input.checked = false;

                        label.classList.add('unavailable');

                    } else {

                        input.disabled = false;

                        label.classList.remove('unavailable');

                    }

                });

            })

            .catch(error => {
                console.error('Gagal memeriksa jadwal:', error);
            });

    }


    // KETIKA TANGGAL BERUBAH

    tanggalInput.addEventListener('change', cekJadwal);


    // KETIKA HALAMAN PERTAMA DIBUKA

    cekTanggalLibur();

    if (!tanggalDiblokir.includes(tanggalInput.value)) {
        cekJadwal();
    }

});

</script>

@endsection
