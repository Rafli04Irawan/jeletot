<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @mixin IdeHelperTunjangan
 */
class Tunjangan extends Model
{
     use HasFactory;

    protected $table = 'tunjangan'; // nama tabel
    protected $primaryKey = 'id';  // primary key

    protected $fillable = [
        'name',
        'nik',
        'no_rekening',
        'nama_rekening',
        'jenis',
        'keterangan',
        'nominal',
        'pimcab_approved',
        'admin_approved',
    ];

    protected $casts = [
        'nominal'     => 'integer',
    ];
}
