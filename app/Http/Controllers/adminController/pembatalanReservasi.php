<?php

namespace App\Http\Controllers\adminController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reservasi;
use App\Models\Pesan;
use App\Models\Pelanggan;

class pembatalanReservasi extends Controller
{
  /**
   * Display a listing of the resource.
   */
  public function index($id, Request $request)
  {
    $reservasi = Reservasi::find($id);
    if ($reservasi) {
      $reservasi->delete();
    }

    $id_pelanggan = $request->id_pelanggan;
    $pelanggan = Pelanggan::find($id_pelanggan);

    if ($pelanggan) {

      $pesan = $request->pesanPembatalan;

      $pelanggan = Pelanggan::where('id_pelanggan', $id_pelanggan)->first();
      $user_id = $pelanggan->user_id;
      $subjek = 'Pembatalan Reservasi';
      $tanggal_reservasi = $request->tanggal_reservasi;
      $paket = $request->paket_layanan;
      $mulai = $request->jam_mulai;
      $selesai = $request->jam_selesai;

      $PesanLengkap = "$pesan \n \n" .
        "Tanggal Reservasi : $tanggal_reservasi \n" .
        "Paket Layanan : $paket \n" .
        "Jam Mulai : $mulai \n" .
        "Jam Selesai : $selesai \n" .
        "Status : Dibatalkan";

      Pesan::create([
        'id_user' => $user_id,
        'nama_pengirim' => 'Sistem',
        'email' => '-',
        'nomor_hp' => '-',
        'subjek' => $subjek,
        'pesan' => $PesanLengkap,
        'tanggal' => $tanggal_reservasi,
        'dibaca' => 0
      ]);
    }

    return redirect()->route('admin.dashboard');
  }

  /**
   * Show the form for creating a new resource.
   */
  public function create()
  {
    //
  }

  /**
   * Store a newly created resource in storage.
   */
  public function store() {}

  /**
   * Display the specified resource.
   */
  public function show(string $id)
  {
    //
  }

  /**
   * Show the form for editing the specified resource.
   */
  public function edit(string $id)
  {
    //
  }

  /**
   * Update the specified resource in storage.
   */
  public function update(Request $request, string $id)
  {
    //
  }

  /**
   * Remove the specified resource from storage.
   */
  public function destroy(string $id)
  {
    //
  }
}
