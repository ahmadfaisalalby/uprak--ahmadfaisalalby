<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswa';

    protected $fillable = [
        'user_id',
        'orang_tua_user_id',
        'nis',
        'nama',
        'nama_ortu',
        'no_ortu',
        'foto_wajah',
        'kode_ortu',
        'jenis_kelamin',
        'kelas_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function orangTuaUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'orang_tua_user_id');
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function absensi(): HasMany
    {
        return $this->hasMany(Absensi::class, 'siswa_id');
    }

    public function deskripsiWajah(): HasMany
    {
        return $this->hasMany(DeskripsiWajah::class, 'siswa_id');
    }

    public function absensiHarian(): HasMany
    {
        return $this->hasMany(AbsensiHarian::class, 'siswa_id');
    }

    public function leaveRequests(): HasMany
    {
        return $this->hasMany(LeaveRequest::class, 'student_id');
    }
}
