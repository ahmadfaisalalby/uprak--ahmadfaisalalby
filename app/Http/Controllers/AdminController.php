<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\SesiAbsensi;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses hanya untuk admin.');
        }

        $jumlahGuru = Guru::count();
        $jumlahSiswa = Siswa::count();
        $jumlahKelas = Kelas::count();

        $jumlahAdmin = User::where('role', 'admin')->count();

        $sesiAktif = SesiAbsensi::where('status', 'aktif')
            ->with(['kelas', 'guru'])
            ->latest('mulai_sesi')
            ->get();

        $jumlahSesiHariIni = SesiAbsensi::whereDate(
            'mulai_sesi',
            today()
        )->count();

        return view('admin.dashboard', compact(
            'jumlahGuru',
            'jumlahSiswa',
            'jumlahKelas',
            'jumlahAdmin',
            'sesiAktif',
            'jumlahSesiHariIni'
        ));
    }

    public function faceAttendance(): RedirectResponse
    {
        abort_unless(Auth::user()->role === 'admin', 403, 'Akses hanya untuk admin.');

        return redirect()->route('admin.absensi-wajah.scan');
    }
}
