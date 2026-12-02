<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Absensi extends Model
{
    use HasFactory;

    protected $table = 'absensi';

    protected $fillable = [
        'siswa_id',
        'sesi_absensi_id',
        'tanggal',
        'waktu_absensi',
        'foto_bukti',
        'jenis_bukti',
        'keterangan',
        'status_verifikasi',
        'catatan_wali_kelas',
        'diverifikasi_pada',
        'status',
        'keakuratan_wajah',
        'jenis_liveness',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'waktu_absensi' => 'datetime:H:i:s',
            'diverifikasi_pada' => 'datetime',
        ];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function sesiAbsensi(): BelongsTo
    {
        return $this->belongsTo(SesiAbsensi::class, 'sesi_absensi_id');
    }
}
