<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @mixin IdeHelperKoperasi
 */
class Koperasi extends Model
{
    use HasFactory;

    protected $table = 'koperasi'; // nama tabel
    protected $primaryKey = 'id';  // primary key

    protected $fillable = [
        'nik',
        'nama',
        'keperluan',
        'id_cabang',        
        'pinjaman',
        'simpanan',
        'lama_angsuran',
        'angsuran_pokok',
        'potongan',
        'rekening',
        'nama_rek',
        'pimcab_approved',
        'admin_approved',
    ];

    protected $casts = [
        'nik'             => 'integer',
        'id_cabang'       => 'string',
        'pinjaman'        => 'integer',
        'simpanan'        => 'integer',
        'lama_angsuran'   => 'integer',
        'angsuran_pokok'  => 'integer',
        'potongan'        => 'integer',
        'rekening'        => 'integer',
    ];

    /**
     * Relasi ke model Cabang
     */
    public function cabang()
    {
        return $this->belongsTo(Cabang::class, 'id_cabang');
    }
}
