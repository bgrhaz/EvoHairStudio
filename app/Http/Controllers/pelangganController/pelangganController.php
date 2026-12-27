<?php

namespace App\Http\Controllers\pelangganController;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Pegawai;
use App\Models\Reservasi;
use App\Models\Pelanggan;

class pelangganController extends Controller
{
  /**
   * Display a listing of the resource.
   */
  public function index()
  {
    $pelanggan = Pelanggan::where('user_id', Auth::id())->first();
    $reservasi = Reservasi::where('id_pelanggan', $pelanggan->id_pelanggan)
      ->where('tanggal_reservasi', '>=', today())
      ->where('jam_selesai', '>=', now())
      ->where('status_reservasi', '=', 'belum selesai')
      ->get();

    $pegawai = Pegawai::leftjoin('fotos', 'fotos.user_id', '=', 'pegawai.user_id')
      ->where('pegawai.status_aktif', 'aktif')
      ->select('pegawai.*', 'fotos.*')->get();

    return view('content.pelanggan-interface.beranda', compact('pegawai', 'reservasi'));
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
  public function store(Request $request)
  {
    //
  }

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
