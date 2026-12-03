<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ModelKebun extends Model
{
    use HasFactory;

    protected $table = 'kebuns';

    protected $fillable = [
        'kode_wilayah',
        'nama_wilayah',
        'lokasi',
        'luas_hektar',
        'komoditas',
        'kategori',
        'status',
        'user_id',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'luas_hektar' => 'decimal:2',
        ];
    }

    public function penanggungJawab(): BelongsTo
    {
        return $this->belongsTo(ModelUser::class, 'user_id');
    }
}