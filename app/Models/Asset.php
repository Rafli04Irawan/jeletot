<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class Asset
 *
 * @property int $id
 * @property int $id_cabang
 * @property string $inventaris
 * @property \Illuminate\Support\Carbon $tanggal_dibutuhkan
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read Cabang $cabang
 * @mixin IdeHelperAsset
 */
class Asset extends Model
{
    use HasFactory;

    protected $table = 'assets';

    protected $fillable = [
        'id_cabang',
        'inventaris',
        'tanggal_dibutuhkan',
    ];

    protected $casts = [
        'tanggal_dibutuhkan' => 'date',
    ];

    public function cabang(): BelongsTo
    {
        return $this->belongsTo(Cabang::class, 'id_cabang');
    }
}
