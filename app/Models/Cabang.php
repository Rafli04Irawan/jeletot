<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class Cabang
 *
 * @property int $id
 * @property string $nama
 * @property string $lokasi
 * @mixin IdeHelperCabang
 */
class Cabang extends Model
{
    use HasFactory;

        /**
     * Menentukan nama tabel yang terhubung dengan model ini.
     *
     * @var string
     */
    protected $table = 'cabang';

    /**
     * Atribut yang dapat diisi secara massal (mass assignable).
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama',
        'alamat',
    ];

    /**
     * Mendefinisikan relasi one-to-many ke model Asset.
     * Satu cabang bisa memiliki banyak aset.
     */
    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class, 'id_cabang');
    }
    public function koperasi(): HasMany
    {
        return $this->hasMany(Asset::class, 'id_cabang');
    }
}
