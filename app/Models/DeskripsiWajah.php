<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeskripsiWajah extends Model
{
    protected $table = 'deskripsi_wajah';

    protected $fillable = ['siswa_id', 'nomor_sampel', 'descriptor', 'direkam_oleh'];

    protected function casts(): array
    {
        return ['descriptor' => 'encrypted:array'];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }
}
