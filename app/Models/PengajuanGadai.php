<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PengajuanGadai extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pengajuan_gadai';

    protected $primaryKey = 'id';

    protected $fillable = [
        'user_id',
        'motor_merk',
        'tahun',
        'no_polisi',      //Nomor Polis
        'no_mesin',      // Nomor Mesin
        'foto_motor',    // Path Foto Motor
        'nilai_taksiran',
        'status',
        'lokasi',
        'tanggal_penyerahan',
        'tanggal_jatuh_tempo',
        'catatan_petugas',
    ];

    /**
     * Atribut yang harus di-cast ke tipe native.
     * @var array
     */
    protected $casts = [
        'nilai_taksiran' => 'decimal:2',
        'tanggal_penyerahan' => 'datetime',
        'tahun' => 'integer', // Casting untuk tahun
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    // Relasi: sebuah pengajuan punya satu pengembalian

}
