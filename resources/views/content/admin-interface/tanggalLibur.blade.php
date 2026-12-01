@extends('layouts/admin-layout/app')
@section('title', 'Dashboard - Analytics')

@section('vendor-style')
  @vite(['resources/assets/vendor/libs/apex-charts/apex-charts.scss'])
@endsection

@section('vendor-script')
  @vite(['resources/assets/vendor/libs/apex-charts/apexcharts.js'])
@endsection

@section('page-script')
  @vite(['resources/assets/js/dashboards-analytics.js'])
@endsection

@section('content')
  <div class="row gy-6">
    <div class="col-12">
      <div class="card">

        {{-- Header --}}
        <div class="card-header d-flex justify-content-between align-items-center">
          <form action="{{ route('admin.SubmitTanggalLibur') }}" method="POST">
            @csrf

            <div class="position-relative w-100">
              <h5 class="card-title mb-1">Pengaturan Tanggal Libur Studio</h5>
              <small class="text-muted">Buat Tanggal Libur</small>
              <input type="date" name="tanggal_libur" id="tanggal_libur" class="form-control" min="{{ date('Y-m-d') }}">
              <button class="btn btn-success mt-2">Masukkan Tanggal</button>
            </div>
          </form>
        </div>
      </div>

      <div class="card mt-6">
        <div class="table-responsive">
          <table class="table">
            <thead>
              <tr>
                <td>No</td>
                <td>Tanggal Libur</td>
                <td>Aksi</td>
              </tr>
            </thead>
            <tbody>
              @foreach ($tanggal_libur as $tanggal)
                <tr>
                  <td class="w-50">{{ $loop->iteration }}</td>
                  <td class="w-50">{{ $tanggal->tanggal_libur }}</td>
                  <td>
                    <a href="{{ route('admin.HapusTanggalLibur', $tanggal->id_tanggal_libur) }}"
                      class="btn btn-danger">Hapus</a>
                  </td>
                </tr>
              @endforeach

            </tbody>
          </table>
        </div>
      </div>



    </div>
  </div>
@endsection
