<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TanggalLibur extends Model
{
  protected $table = 'tanggal_libur';
  protected $primaryKey = 'id_tanggal_libur';
  public $timestamps = true;
  protected $fillable = [
    'id_admin',
    'tanggal_libur'
  ];
}
