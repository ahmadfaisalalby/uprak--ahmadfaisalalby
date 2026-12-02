<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class SiswaController extends Controller
{
    /**
     * Menampilkan dashboard siswa.
     */
    public function dashboard()
    {
        /** @var User $user */
        $user = Auth::user();

        // Pastikan pengguna memiliki role siswa
        if ($user->role !== 'siswa') {
            abort(403, 'Akses hanya untuk siswa.');
        }

        // Mengambil data profil siswa
        $siswa = $user->siswa()
            ->with('kelas')
            ->firstOrFail();

        // Mengambil lima riwayat absensi terbaru
        $absensiTerbaru = $siswa->absensi()
            ->with('sesiAbsensi')
            ->orderByDesc('tanggal')
            ->orderByDesc('waktu_absensi')
            ->limit(5)
            ->get();

        // Menghitung jumlah kehadiran
        $jumlahHadir = $siswa->absensi()
            ->where('status', 'hadir')
            ->count();

        // Menghitung jumlah keterlambatan
        $jumlahTerlambat = $siswa->absensi()
            ->where('status', 'terlambat')
            ->count();

        // Menghitung jumlah izin
        $jumlahIzin = $siswa->absensi()
            ->where('status', 'izin')
            ->count();

        // Menghitung jumlah sakit
        $jumlahSakit = $siswa->absensi()
            ->where('status', 'sakit')
            ->count();

        // Menghitung jumlah alpa
        $jumlahAlpa = $siswa->absensi()
            ->where('status', 'alpa')
            ->count();

        return view('siswa.dashboard', compact(
            'siswa',
            'absensiTerbaru',
            'jumlahHadir',
            'jumlahTerlambat',
            'jumlahIzin',
            'jumlahSakit',
            'jumlahAlpa'
        ));
    }

    /**
     * Menampilkan seluruh riwayat absensi siswa.
     */
    public function riwayat()
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user->role !== 'siswa') {
            abort(403, 'Akses hanya untuk siswa.');
        }

        $siswa = $user->siswa()->firstOrFail();

        $riwayatAbsensi = $siswa->absensi()
            ->with('sesiAbsensi')
            ->orderByDesc('tanggal')
            ->orderByDesc('waktu_absensi')
            ->paginate(15);

        return view('siswa.riwayat-absensi', compact(
            'siswa',
            'riwayatAbsensi'
        ));
    }
}