<?php

namespace App\Http\Controllers\adminController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TanggalLibur;
use App\Models\Admin;

class LiburController extends Controller
{
  /**
   * Display a listing of the resource.
   */
  public function index()
  {
    $tanggal_libur = TanggalLibur::where('tanggal_libur', '>', now())
      ->orderBy('tanggal_libur', 'asc')
      ->get();
    return view('content.admin-interface.tanggalLibur', compact('tanggal_libur'));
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
    $user_id = Auth::id();
    $admin = Admin::where('user_id', $user_id)->first();

    $id_admin = $admin->id_admin;
    $tanggal = $request->tanggal_libur;

    TanggalLibur::create([
      'id_admin' => $id_admin,
      'tanggal_libur' => $tanggal
    ]);

    return redirect()->route('admin.PengaturanStudio');
  }

  /**
   * Display the specified resource.
   */
  public function show(string $id) {}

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
    $tanggal_libur = TanggalLibur::findOrFail($id);
    $tanggal_libur->delete();

    return redirect()->route('admin.PengaturanStudio');
  }
}
