<?php

namespace App\Http\Controllers\authentications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Pelanggan;

class RegisterBasic extends Controller
{
  public function index()
  {
    return view('content.authentications.auth-register-basic');
  }

  public function store(Request $request)
  {

    $request->validate([
        'email'    => 'required|email|unique:user,email', // Format: unique:nama_tabel,nama_kolom
    ], [
        // 2. Custom pesan error dalam bahasa Indonesia (opsional)
        'email.unique'   => 'Email ini sudah digunakan, silakan gunakan email lain.',
        'email.required' => 'Email wajib diisi.',
        'email.email'    => 'Format email tidak valid.',
    ]);

    $data['role'] = $request->role;
    $data['namaLengkap'] = $request->namaLengkap;
    $data['username'] = $request->username;
    $data['email'] = $request->email;
    $data['nomor_hp'] = $request->nomor_hp;

    $data['password'] =  Hash::make($request->password);

    $user = User::create($data);
    $user_id = $user->user_id;
    Pelanggan::create([
      'user_id' => $user_id,
      'nama_pelanggan' => $request->namaLengkap,
      'email' => $request->email,
      'nomor_hp' => $request->nomor_hp,
    ]);

    return redirect()->route('login');
  }
}
