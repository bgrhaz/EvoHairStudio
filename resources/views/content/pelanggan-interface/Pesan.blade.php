@extends('layouts.pelanggan-layout.app')

@php
  use Illuminate\Support\Facades\Auth;
  use App\Models\Pesan;

  $user_id = Auth::id();
  $JumlahPesan = Pesan::where('id_user', $user_id)->where('nama_pengirim', 'Sistem')->where('dibaca', 0)->get();
@endphp

@section('page-script')
  @vite(['resources/assets/js/dashboards-analytics.js'])
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const pengirim = document.getElementById('namaPengirim');
      const subjek = document.getElementById('subjekPesan');
      const tanggal = document.getElementById('tanggalPesan');
      const pesan = document.getElementById('isiPesan');
      const notifBadge = document.getElementById('notif-pelanggan');

      const modal = document.getElementById('messageModal');

      modal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;

        const dataPengirim = button.getAttribute('data-pengirim');
        const dataSubjek = button.getAttribute('data-subjek');
        const dataTanggal = button.getAttribute('data-tanggal');
        const dataPesan = button.getAttribute('data-pesan');
        const url = button.getAttribute('data-url');
        const id = button.getAttribute('data-id');
        let notifUpdate = Number(notifBadge.innerText);

        pengirim.textContent = dataPengirim;
        subjek.textContent = dataSubjek;
        tanggal.textContent = dataTanggal;
        pesan.textContent = dataPesan;


        fetch(url, {
          method: 'PATCH',
          headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
            'Content-Type': 'application/json'
          }
        }).then(response => response.json()).then(data => {
          if (data.success) {
            const badge = document.getElementById(`badge-${id}`);

            if (badge && badge.classList.contains('unread')) {
              if (notifUpdate > 0) {
                notifBadge.innerText = notifUpdate - 1;
              } else if (notifUpdate == 0) {
                notifBadge.classList.remove('notif-pelanggan');
                notifBadge.innerHTML = '';
              }

              badge.classList.replace('unread', 'read');
              badge.innerText = 'Sudah Dibaca';
            }


          }
        }).catch(error => {
          console.error('Terjadi kesalahan:', error);
        });

      });



    });
  </script>
@endsection

@section('content')
  <div class="inbox-page">

    <div class="inbox-layout">

      <!-- DAFTAR PESAN -->
      <div class="inbox-card">
        <div class="inbox-card-header">
          <h4 class="text-primary">Daftar Pesan</h4>
        </div>

        <div class="table-responsive">
          <table class="inbox-table">
            <thead>
              <tr>
                <th>No</th>
                <th>Pengirim</th>
                <th>Subjek</th>
                <th>Status</th>
                <th>Detail</th>
              </tr>
            </thead>

            <tbody>
              @foreach ($Pesan as $pesan)
                <tr>
                  <td>{{ ($Pesan->currentPage() - 1) * $Pesan->perPage() + $loop->iteration }}</td>
                  <td>{{ $pesan->nama_pengirim }}</td>
                  <td>{{ $pesan->subjek }}</td>
                  <td>
                    @if ($pesan->dibaca == 0)
                      <span class="badge-status unread" id="badge-{{ $pesan->id_pesan }}">
                        Belum Dibaca
                      </span>
                    @else
                      <span class="badge-status read" id="">
                        Sudah Dibaca
                      </span>
                    @endif

                  </td>
                  <td>
                    <button class="btn-read" data-bs-toggle="modal" data-bs-target="#messageModal"
                      data-pengirim="{{ $pesan->nama_pengirim }}" data-subjek="{{ $pesan->subjek }}"
                      data-tanggal="{{ $pesan->tanggal }}" data-pesan="{{ $pesan->pesan }}"
                      data-url="{{ route('PesanDibacaPelanggan', $pesan->id_pesan) }}" data-id="{{ $pesan->id_pesan }}">
                      Baca
                    </button>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
          <div>
            {{ $Pesan->links('pagination::bootstrap-5') }}
          </div>
        </div>
      </div>

      <!-- KARTU BANTUAN -->
      <div class="help-card">
        <div class="help-content">
          <div class="help-icon">✉</div>

          <h4 class="text-primary">Membutuhkan bantuan?</h4>

          <p>
            Tim kami siap membantu Anda menyelesaikan
            kendala atau menjawab pertanyaan yang dialami.
          </p>

          <a href="{{ url('/kontak') }}" class="btn-help">
            Hubungi Admin
          </a>
        </div>
      </div>

    </div>
  </div>

  <!-- MODAL BACA PESAN -->
  <div class="modal fade" id="messageModal" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title" id="messageModalLabel">
            Detail Pesan
          </h5>

          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
          </button>
        </div>


        <div class="modal-body">

          <div class="message-info">

            <div class="mb-3">
              <label class="form-label fw-bold">Nama Pengirim</label>
              <div class="form-control bg-light" id="namaPengirim">
                Admin DIMENSI EVO
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label fw-bold">Subjek</label>
              <div class="form-control bg-light" id="subjekPesan">
                Reservasi Berhasil
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label fw-bold">Tanggal</label>
              <div class="form-control bg-light" id="tanggalPesan">
                25 November 2026
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label fw-bold">Isi Pesan</label>
              <div class="form-control bg-light message-text" id="isiPesan">
                Selamat! Reservasi Anda berhasil dikonfirmasi.
                Terima kasih telah memilih DIMENSI EVO HAIR STUDIO.
                Kami tunggu kedatangan Anda!
              </div>
            </div>

          </div>

        </div>


        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            Tutup
          </button>
        </div>

      </div>
    </div>
  </div>
@endsection
