@extends('layouts/admin-layout/app')
@section('title', 'Dashboard - Admin')

@section('vendor-style')
  @vite(['resources/assets/vendor/libs/apex-charts/apex-charts.scss'])
@endsection

@section('vendor-script')
  @vite(['resources/assets/vendor/libs/apex-charts/apexcharts.js'])
@endsection

@section('page-script')
  @vite(['resources/assets/js/dashboards-analytics.js'])

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      //Mengirimkan Pesan Pembatalan Reservasi Online - Start
      const modalPembatalanReservasi = document.getElementById('modalPembatalanReservasi');
      const tdNama = document.getElementById('tdNama');
      const tdAntrian = document.getElementById('tdAntrian');
      const tdJadwal = document.getElementById('tdJadwal');
      const tdPaket = document.getElementById('tdPaket');
      const inputIdPelanggan = document.getElementById('id_pelanggan_pembatalan');
      const inputTanggalReservasi = document.getElementById('input_tanggal_reservasi');
      const inputPaketLayanan = document.getElementById('paket_layanan');
      const inputJamMulai = document.getElementById('jam_mulai');
      const inputJamSelesai = document.getElementById('jam_selesai');
      const formPembatalanReservasi = document.getElementById('form-pembatalan-reservasi');
      let url = `{{ route('admin.pembatalanReservasi', ':id') }}`

      modalPembatalanReservasi.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');
        const nama = button.getAttribute('data-nama');
        const antrian = button.getAttribute('data-antrian');
        const mulai = button.getAttribute('data-jadwal-mulai');
        const selesai = button.getAttribute('data-jadwal-selesai');
        const paket = button.getAttribute('data-paket-layanan');
        const idReservasi = button.getAttribute('data-id-reservasi');
        const tanggalReservasi = button.getAttribute('data-tanggal-reservasi');

        tdNama.innerText = nama;
        tdAntrian.innerText = antrian;
        tdJadwal.innerText = `Mulai: ${mulai} \nSelesai: ${selesai}`;
        tdPaket.innerText = paket;
        inputIdPelanggan.value = id;
        inputTanggalReservasi.value = tanggalReservasi;
        inputPaketLayanan.value = paket;
        inputJamMulai.value = mulai;
        inputJamSelesai.value = selesai;

        url = url.replace(':id', idReservasi);
        formPembatalanReservasi.action = url;
      });
      //Mengirimkan Pesan Pembatalan Reservasi Online - End

      const modalBayar = document.getElementById('modalBayar');

      const inputNama = document.getElementById('inputNamaPelanggan');
      const inputTotal = document.getElementById('inputTotalBayar');
      const inputUang = document.getElementById('inputUangBayar');

      const displayKembalian = document.getElementById('displayKembalian');
      const inputKembalian = document.getElementById('inputKembalian');

      const peringatanKurang = document.getElementById('peringatanKurang');
      const btnSimpan = document.getElementById('btnSimpanBayar');

      function formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID').format(angka);
      }

      // Mengambil data dari tombol yang diklik
      modalBayar.addEventListener('show.bs.modal', function(event) {

        const button = event.relatedTarget;

        const id = button.getAttribute('data-id');
        const id_reservasi = button.getAttribute('data-id-reservasi');
        const nama = button.getAttribute('data-nama');
        const antrian = button.getAttribute('data-antrian');
        const total = parseInt(button.getAttribute('data-total')) || 0;
        const id_pegawai = button.getAttribute('data-id-pegawai');
        const id_layanan = button.getAttribute('data-id-kategori');

        document.getElementById('inputReservasiId').value = id_reservasi;
        document.getElementById('modalAntrian').textContent = antrian;
        document.getElementById('inputIdPegawai').value = id_pegawai;
        document.getElementById('inputKodeReservasi').value = antrian;
        document.getElementById('inputIdLayanan').value = id_layanan;
        document.getElementById('id_pelanggan').value = id;

        inputNama.value = nama;
        inputTotal.value = total;

        // Reset pembayaran
        inputUang.value = '';
        displayKembalian.value = '0';
        inputKembalian.value = 0;

        peringatanKurang.classList.add('d-none');
        btnSimpan.disabled = true;
      });

      // Menghitung kembalian
      inputUang.addEventListener('input', function() {

        const total = parseInt(inputTotal.value) || 0;
        const uang = parseInt(this.value) || 0;

        const kembalian = uang - total;

        if (uang >= total && total > 0) {

          displayKembalian.value = formatRupiah(kembalian);

          displayKembalian.classList.remove('text-danger');
          displayKembalian.classList.add('text-success');

          inputKembalian.value = kembalian;

          peringatanKurang.classList.add('d-none');
          btnSimpan.disabled = false;

        } else {

          displayKembalian.value = '0';

          inputKembalian.value = 0;

          displayKembalian.classList.remove('text-success');
          displayKembalian.classList.add('text-danger');

          peringatanKurang.classList.remove('d-none');
          btnSimpan.disabled = true;
        }
      });

    });
  </script>


  <script>
    document.addEventListener('DOMContentLoaded', function() {

      const tanggalInput = document.getElementById('tanggal_reservasi');
      const barbermanDipilih = document.getElementById('barbermanDipilih');
      const btnReservasi = document.getElementById('btnReservasi');

      const tanggalDiblokir = @json($tanggal_libur);

      const urlTemplate = @json(route('admin.cekJadwal', [
              'id' => '__ID__',
          ]));

      // Menyimpan data jadwal barberman
      let dataJadwal = new Map();


      // ==========================================
      // FUNGSI CEK WAKTU REAL-TIME
      // ==========================================

      function perbaruiStatusJadwal() {

        const tanggal = tanggalInput.value;

        if (!tanggal) return;

        const sekarang = new Date();

        document.querySelectorAll('.slot-jadwal').forEach(input => {

          const label = document.getElementById('label-' + input.id);

          const idJam = Number(input.dataset.jam);
          const waktu = input.dataset.waktu;

          const jadwal = dataJadwal.get(idJam);

          // Barberman tidak memiliki jadwal tersebut
          if (!jadwal) {

            input.disabled = true;
            input.checked = false;
            input.value = '';

            label.classList.remove(
              'btn-outline-primary',
              'btn-outline-danger'
            );

            label.classList.add('btn-outline-secondary');

            return;
          }

          // Mengisi ID jadwal agar terkirim saat form disubmit
          input.value = jadwal.id_jadwal;

          // Membandingkan tanggal dan jam dengan waktu sekarang
          const waktuSlot = new Date(`${tanggal}T${waktu}`);
          const sudahLewat = waktuSlot <= sekarang;

          // Memeriksa apakah jam sudah dipesan
          const sudahDipesan =
            jadwal.terpakai == true ||
            jadwal.terpakai == 1 ||
            jadwal.terpakai === '1';

          // Jika salah satu kondisi terpenuhi
          const tidakTersedia = sudahLewat || sudahDipesan;

          input.disabled = tidakTersedia;

          if (tidakTersedia) {

            input.checked = false;

            label.classList.remove('btn-outline-primary');
            label.classList.add('btn-outline-danger');

          } else {

            label.classList.remove(
              'btn-outline-danger',
              'btn-outline-secondary'
            );

            label.classList.add('btn-outline-primary');

          }

        });

      }


      // ==========================================
      // FUNGSI MENGAMBIL JADWAL DARI DATABASE
      // ==========================================

      async function cekJadwal() {

        const idPegawai = barbermanDipilih.value;
        const tanggal = tanggalInput.value;

        if (!idPegawai || !tanggal) return;

        const url = urlTemplate.replace(
          '__ID__',
          encodeURIComponent(idPegawai)
        );

        try {

          const response = await fetch(
            url + '?tanggal_reservasi=' + encodeURIComponent(tanggal)
          );

          if (!response.ok) {
            throw new Error('Gagal mengambil jadwal');
          }

          const data = await response.json();

          console.log('Data jadwal:', data);

          // Menyimpan jadwal berdasarkan id_jam
          dataJadwal = new Map(
            data.map(item => [Number(item.id_jam), item])
          );

          // Periksa kembali semua slot
          perbaruiStatusJadwal();

        } catch (error) {

          console.error('Gagal mengecek jadwal:', error);

        }

      }

      // console.log('DATA JADWAL:', data);


      // ==========================================
      // VALIDASI TANGGAL LIBUR
      // ==========================================

      function cekTanggalLibur() {

        if (tanggalDiblokir.includes(tanggalInput.value)) {

          const tanggalLibur = tanggalInput.value;

          btnReservasi.disabled = true;
          btnReservasi.classList.remove('btn-primary');
          btnReservasi.classList.add('btn-danger');

          btnReservasi.textContent = `Studio Libur pada ${tanggalLibur}`;

        } else {

          btnReservasi.disabled = false;

          btnReservasi.classList.remove('btn-danger');
          btnReservasi.classList.add('btn-primary');

          btnReservasi.textContent = 'Ajukan Reservasi';

        }

      }


      // ==========================================
      // EVENT LISTENER
      // ==========================================

      // Saat halaman dibuka
      cekTanggalLibur();
      cekJadwal();

      // Saat tanggal berubah
      tanggalInput.addEventListener('change', function() {

        cekTanggalLibur();
        cekJadwal();

      });

      // Saat barberman diganti
      barbermanDipilih.addEventListener('change', cekJadwal);

      // Saat modal dibuka
      document.getElementById('modalInputWalkIn')
        .addEventListener('shown.bs.modal', function() {

          cekTanggalLibur();
          cekJadwal();

        });

      // Periksa waktu setiap 30 detik
      setInterval(perbaruiStatusJadwal, 30000);

    });
  </script>

@endsection

@section('content')
  <div class="row gy-6">

    <!-- 1. Penghasilan Hari Ini -->
    <div class="col-md-12 col-lg-4">
      <div class="card h-100">
        <div class="card-body">
          <div class="d-flex align-items-center justify-content-between mb-2">
            <h5 class="card-title mb-0">Penghasilan Hari Ini</h5>
            <div class="avatar">
              <div class="avatar-initial bg-label-success rounded shadow-xs">
                <i class="ri-money-dollar-circle-line ri-24px"></i>
              </div>
            </div>
          </div>
          <p class="text-muted mb-3">Total pendapatan masuk hari ini</p>
          @php
            $uang = 0.0;
            foreach ($penghasilan as $hasil) {
                $uang += $hasil->total_bayar;
            }
          @endphp
          <h3 class="text-primary mb-1">Rp {{ number_format($uang, 0, ',', '.') }}</h3>
          <small class="text-muted">Update otomatis dari transaksi selesai</small>
        </div>
      </div>
    </div>

    <!-- Ringkasan Singkat Hari Ini (Opsional agar sejajar rapi di baris atas) -->
    <div class="col-lg-8">
      <div class="card h-100">
        <div class="card-header">
          <h5 class="card-title mb-1">Ringkasan Antrian Hari Ini</h5>
          <p class="card-subtitle mb-0">Status reservasi pelanggan barbershop</p>
        </div>
        <div class="card-body pt-lg-4">
          <div class="row g-4">
            <div class="col-sm-4">
              <div class="d-flex align-items-center">
                <div class="avatar">
                  <div class="avatar-initial bg-label-primary rounded shadow-xs">
                    <i class="ri-calendar-check-line ri-24px"></i>
                  </div>
                </div>
                <div class="ms-3">
                  <p class="mb-0">Reservasi Online</p>
                  <h5 class="mb-0">{{ count($reservasiOnline) }}</h5>
                </div>
              </div>
            </div>
            <div class="col-sm-4">
              <div class="d-flex align-items-center">
                <div class="avatar">
                  <div class="avatar-initial bg-label-warning rounded shadow-xs">
                    <i class="ri-walk-line ri-24px"></i>
                  </div>
                </div>
                <div class="ms-3">
                  <p class="mb-0">Walk-In</p>
                  <h5 class="mb-0">{{ count($reservasiOffline) }}</h5>
                </div>
              </div>
            </div>
            <div class="col-sm-4">
              <div class="d-flex align-items-center">
                <div class="avatar">
                  <div class="avatar-initial bg-label-info rounded shadow-xs">
                    <i class="ri-scissors-2-line ri-24px"></i>
                  </div>
                </div>
                <div class="ms-3">
                  <p class="mb-0">Selesai Dilayani</p>
                  <h5 class="mb-0">{{ count($penghasilan) }}</h5>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- 2. Table Reservasi Online -->
    <div class="col-12">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center py-3">
          <h5 class="card-title mb-0">Table Reservasi Online</h5>
        </div>
        <div class="table-responsive">
          <table class="table table-hover table-sm align-middle mb-0" style="font-size: 0.85rem;">
            <thead class="table-light">
              <tr>
                <th class="px-3">Pelanggan</th>
                <th class="px-2">Barberman</th>
                <th class="px-2">Paket</th>
                <th class="px-2">Antrian</th>
                <th class="px-2">Jadwal</th>
                <th class="px-2">Total Bayar</th>
                <th class="px-3 text-center">Input Pembayaran</th>
              </tr>
            </thead>
            <tbody class="table-border-bottom-0">
              @foreach ($reservasiOnline as $pelanggan)
                <tr>
                  <td class="px-3">
                    <div class="fw-semibold text-heading">{{ $pelanggan->nama_pelanggan }}</div>
                    <small class="text-muted">{{ $pelanggan->email }}</small><br>
                    <small class="text-muted">{{ $pelanggan->nomor_hp }}</small>
                  </td>
                  <td class="px-2">{{ $pelanggan->nama_pegawai }}</td>
                  <td class="px-2"><span class="badge bg-label-primary">{{ $pelanggan->nama_layanan }}</span></td>
                  <td class="px-2"><span class="badge bg-label-dark">{{ $pelanggan->kode_reservasi }}</span></td>
                  <td class="px-2">
                    <div>Mulai: {{ $pelanggan->jam_mulai }}</div>
                    <small class="text-muted">Selesai: {{ $pelanggan->jam_selesai }}</small>
                  </td>
                  <td class="px-2"><span class="badge bg-label-info">Rp. {{ $pelanggan->total_bayar }}</span></td>
                  <td class="px-3">
                    <div class="d-flex justify-content-center gap-1">

                      <button type="button" class="btn btn-xs btn-success" data-bs-toggle="modal"
                        data-bs-target="#modalBayar" data-id="{{ $pelanggan->id_pelanggan }}"
                        data-nama="{{ $pelanggan->nama_pelanggan }}" data-antrian="{{ $pelanggan->kode_reservasi }}"
                        data-total="{{ $pelanggan->total_bayar }} " data-id-pegawai="{{ $pelanggan->id_pegawai }}"
                        data-id-kategori="{{ $pelanggan->id_layanan }}"
                        data-id-reservasi="{{ $pelanggan->id_reservasi }}">
                        Bayar
                      </button>

                      <button type="button" class="btn btn-xs btn-danger" data-bs-toggle="modal"
                        data-bs-target="#modalPembatalanReservasi" data-id="{{ $pelanggan->id_pelanggan }}"
                        data-nama="{{ $pelanggan->nama_pelanggan }}" data-antrian="{{ $pelanggan->kode_reservasi }}"
                        data-jadwal-mulai="{{ $pelanggan->jam_mulai }}"
                        data-jadwal-selesai="{{ $pelanggan->jam_selesai }}"
                        data-paket-layanan="{{ $pelanggan->nama_layanan }}"
                        data-id-reservasi="{{ $pelanggan->id_reservasi }}"
                        data-tanggal-reservasi="{{ $pelanggan->tanggal_reservasi }}"
                        data-paket-layanan="{{ $pelanggan->nama_layanan }}">Batal</button>
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- 3. Table Reservasi Walk-In -->
    <div class="col-12">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="card-title mb-0">Table Reservasi Walk-In</h5>
          <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalInputWalkIn">
            <i class="ri-add-line me-1"></i> Input Reservasi
          </button>
        </div>
        <div class="table-responsive text-nowrap">
          <table class="table table-hover table-sm align-middle mb-0" style="font-size: 0.85rem;">
            <thead class="table-light">
              <tr>
                <th class="px-3">Pelanggan</th>
                <th class="px-2">Barberman</th>
                <th class="px-2">Paket</th>
                <th class="px-2">Antrian</th>
                <th class="px-2">Jadwal</th>
                <th class="px-2">Total Bayar</th>
                <th class="px-3 text-center">Input Pembayaran</th>
              </tr>
            </thead>
            <tbody class="table-border-bottom-0">
              @foreach ($reservasiOffline as $pelanggan)
                <tr>
                  <td class="px-3">
                    <div class="fw-semibold text-heading">{{ $pelanggan->nama_pelanggan }}</div>
                    <small class="text-muted">{{ $pelanggan->email }}</small><br>
                    <small class="text-muted">{{ $pelanggan->nomor_hp }}</small>
                  </td>
                  <td class="px-2">{{ $pelanggan->nama_pegawai }}</td>
                  <td class="px-2"><span class="badge bg-label-primary">{{ $pelanggan->nama_layanan }}</span></td>
                  <td class="px-2"><span class="badge bg-label-dark">{{ $pelanggan->kode_reservasi }}</span></td>
                  <td class="px-2">
                    <div>Mulai: {{ $pelanggan->jam_mulai }}</div>
                    <small class="text-muted">Selesai: {{ $pelanggan->jam_selesai }}</small>
                  </td>
                  <td class="px-2"><span class="badge bg-label-info">Rp. {{ $pelanggan->total_bayar }}</span></td>
                  <td class="px-3">
                    <div class="d-flex justify-content-center gap-1">

                      <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal"
                        data-bs-target="#modalBayar" data-id="{{ $pelanggan->id_pelanggan }}"
                        data-nama="{{ $pelanggan->nama_pelanggan }}" data-antrian="{{ $pelanggan->kode_reservasi }}"
                        data-total="{{ $pelanggan->total_bayar }}" data-id-pegawai="{{ $pelanggan->id_pegawai }}"
                        data-id-kategori="{{ $pelanggan->id_layanan }}"
                        data-id-reservasi="{{ $pelanggan->id_reservasi }}">
                        Bayar
                      </button>

                      <form action="{{ route('admin.pembatalanReservasi', $pelanggan->id_reservasi) }}" method="GET">
                        <button type="submit" class="btn btn-sm btn-danger">Batal</button>
                      </form>

                    </div>

                  </td>
                </tr>
              @endforeach


            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Modal Pembatalan Reservasi Online -->
    <div class="modal fade" id="modalPembatalanReservasi" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

          <div class="modal-header">
            <h5 class="modal-title">Berikan Pesan Kepada Pelanggan</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal">x</button>
          </div>

          <div class="modal-body">
            <div class="table-responsive">

              <form action="" id="form-pembatalan-reservasi" method="get">


                <table class="table">
                  <thead>
                    <tr>
                      <td>Nama</td>
                      <td>Antrian</td>
                      <td>Jadwal</td>
                      <td>Paket</td>
                    </tr>
                  </thead>
                  <tr>
                    <td id="tdNama">Muhammad Rhazmi</td>
                    <td id="tdAntrian">A-019</td>
                    <td id="tdJadwal">
                      Mulai: 11:00:00
                      Selesai: 11:45:00
                    </td>
                    <td id="tdPaket">Paket Basic - Rp 45.000 (45 Menit)</td>
                  </tr>
                </table>
                <div class="d-flex flex-row h-2.5">
                  <input type="hidden" name="id_pelanggan" id="id_pelanggan_pembatalan" value="">
                  <input type="hidden" name="tanggal_reservasi" id="input_tanggal_reservasi">
                  <input type="hidden" name="paket_layanan" id="paket_layanan">
                  <input type="hidden" name="jam_mulai" id="jam_mulai">
                  <input type="hidden" name="jam_selesai" id="jam_selesai">
                  <input type="text" name="pesanPembatalan" class="form-control form-control-lg">
                  <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">x</button>
                  <button type="submit" class="btn btn-danger">Membatalkan Reservasi</button>

                </div>
              </form>
            </div>
          </div>
          <div class="modal-footer">

          </div>

        </div>
      </div>
    </div>

    <!-- Modal Form Input Reservasi Walk-In -->
    <div class="modal fade" id="modalInputWalkIn" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

          <div class="modal-header">
            <h5 class="modal-title">Ajukan Reservasi Walk-In</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>

          <form action="{{ route('admin.AjukanReservasiOffline') }}" method="POST">
            @csrf

            <div class="modal-body">

              <!-- Nama Pelanggan -->
              <div class="mb-3">
                <label class="form-label">Nama Pelanggan</label>
                <input type="text" name="nama_pelanggan" class="form-control" placeholder="Masukkan nama pelanggan"
                  required>
              </div>

              <!-- Layanan -->
              <div class="mb-3">
                <label class="form-label">Pilih Layanan</label>
                <select name="id_layanan" id="layananDipilih" class="form-select" required>

                  <option value="">-- Pilih Layanan --</option>

                  @foreach ($layanan as $item)
                    <option value="{{ $item->id_layanan }}">
                      {{ $item->nama_layanan }}
                    </option>
                  @endforeach

                </select>
              </div>

              <!-- Barberman -->
              <div class="mb-3">
                <label class="form-label">Pilih Barberman</label>
                <select name="id_pegawai" id="barbermanDipilih" class="form-select" required>

                  @foreach ($barberman as $pegawai)
                    <option value="{{ $pegawai->id_pegawai }}" @selected($loop->first)>
                      {{ $pegawai->nama_pegawai }}
                    </option>
                  @endforeach

                </select>
              </div>

              <!-- Tanggal Reservasi -->
              <div class="mb-3">
                <label class="form-label">Tanggal Reservasi</label>
                <input type="date" name="tanggal_reservasi" id="tanggal_reservasi" class="form-control"
                  value="{{ date('Y-m-d') }}" min="{{ today()->format('Y-m-d') }}" required>
              </div>

              <!-- Nomor Antrian -->
              <!-- Jam Tersedia -->
              <div class="mb-2">
                <label class="form-label">Pilih Jam Tersedia</label>
                <div class="row g-2">
                  @foreach ($jadwal as $jam)
                    <div class="col-4 col-sm-3">

                      <input type="radio" class="btn-check slot-jadwal" name="id_jadwal"
                        id="jadwal-{{ $loop->index }}" value="" data-jam="{{ $jam->id_jam }}"
                        data-waktu="{{ $jam->jam }}" required>

                      <label class="btn btn-outline-primary w-100" id="label-jadwal-{{ $loop->index }}"
                        for="jadwal-{{ $loop->index }}">

                        {{ $jam->jam }}

                      </label>

                    </div>
                  @endforeach

                </div>

                <small class="text-muted">
                  Jam berwarna merah berarti sudah dipesan.
                </small>
              </div>

            </div>

            <div class="modal-footer">
              <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                Batal
              </button>

              <button type="submit" class="btn btn-primary" id="btnReservasi">
                Ajukan Reservasi
              </button>
            </div>

          </form>
        </div>
      </div>
    </div>


    <!-- Modal Pembayaran -->
    <div class="modal fade" id="modalBayar" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

          <div class="modal-header">
            <h5 class="modal-title">
              Input Pembayaran (<span id="modalAntrian">-</span>)
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>

          <form action="{{ route('admin.transaksi') }}" method="POST">
            @csrf

            <input type="hidden" name="id_reservasi" id="inputReservasiId">
            <input type="hidden" name="id_pegawai" id="inputIdPegawai">
            <input type="hidden" name="kode_reservasi" id="inputKodeReservasi">
            <input type="hidden" name="id_layanan" id="inputIdLayanan">

            <div class="modal-body">

              <div class="mb-3">
                <label class="form-label">Nama Pelanggan</label>
                <input type="text" name="nama_pelanggan" id="inputNamaPelanggan" class="form-control" readonly>
              </div>

              <div class="mb-3">
                <label class="form-label">Total Bayar</label>
                <div class="input-group">
                  <span class="input-group-text">Rp</span>
                  <input type="number" name="total_bayar" id="inputTotalBayar" class="form-control fw-bold" readonly>
                </div>
              </div>

              <div class="mb-3">
                <label class="form-label">Uang Diterima</label>
                <div class="input-group">
                  <span class="input-group-text">Rp</span>
                  <input type="number" name="uang_diterima" id="inputUangBayar" class="form-control"
                    placeholder="Masukkan nominal uang" required>
                </div>
              </div>

              <div class="mb-2">
                <label class="form-label">Kembalian</label>
                <div class="input-group">
                  <span class="input-group-text">Rp</span>
                  <input type="text" id="displayKembalian" class="form-control fw-bold text-success" value="0"
                    readonly>
                </div>

                <input type="hidden" name="kembalian" id="inputKembalian">
                <input type="hidden" name="id_pelanggan" id="id_pelanggan">

                <small id="peringatanKurang" class="text-danger d-none">
                  Uang pembayaran masih kurang!
                </small>
              </div>

            </div>

            <div class="modal-footer">
              <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                Batal
              </button>

              <button type="submit" id="btnSimpanBayar" class="btn btn-success" disabled>
                Konfirmasi Bayar
              </button>
            </div>

          </form>
        </div>
      </div>
    </div>
  </div>




@endsection
