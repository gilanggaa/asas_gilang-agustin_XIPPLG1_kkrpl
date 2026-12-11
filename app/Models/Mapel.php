<?php

namespace App\Models;

use Database\Factories\MapelFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable(['id_mapel', 'nama_mapel'])]
class Mapel extends Model
{
    /** @use HasFactory<MapelFactory> */
    use HasFactory;

    protected $table = 'tbl_mapel';

    protected $primaryKey = 'id_mapel';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected static function booted(): void
    {
        static::creating(function (Mapel $mapel): void {
            if (blank($mapel->id_mapel)) {
                do {
                    $id = Str::upper(Str::random(10));
                } while (static::whereKey($id)->exists());

                $mapel->id_mapel = $id;
            }
        });
    }

    public function gurus(): HasMany
    {
        return $this->hasMany(Guru::class, 'id_mapel', 'id_mapel');
    }
}
