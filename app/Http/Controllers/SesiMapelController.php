<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\SesiAbsensi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SesiMapelController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        abort_unless(in_array($user->role, ['admin', 'guru'], true), 403);

        $kelasQuery = Kelas::with(['guru', 'sesiAbsensi' => fn ($query) => $query->where('status', 'aktif')->whereNotNull('mapel')]);

        if ($user->role === 'guru') {
            abort_if(! $user->guru, 403, 'Data guru tidak ditemukan.');
            $kelasQuery->where('guru_id', $user->guru->id);
        }

        $kelas = $kelasQuery->orderBy('nama_kelas')->get();

        return view('absensi.sesi-mapel', compact('kelas'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();
        abort_unless(in_array($user->role, ['admin', 'guru'], true), 403);

        $data = $request->validate([
            'kelas_id' => ['required', 'integer', 'exists:kelas,id'],
            'mapel' => ['required', 'string', 'max:100'],
        ]);

        $kelas = Kelas::findOrFail($data['kelas_id']);
        if ($user->role === 'guru') {
            abort_unless($user->guru && $kelas->guru_id === $user->guru->id, 403);
        }

        $sesiAktif = SesiAbsensi::where('kelas_id', $kelas->id)
            ->where('status', 'aktif')
            ->whereNotNull('mapel')
            ->exists();

        if ($sesiAktif) {
            throw ValidationException::withMessages([
                'kelas_id' => 'Kelas ini sudah memiliki sesi mapel aktif. Tutup sesi tersebut sebelum membuka sesi baru.',
            ]);
        }

        SesiAbsensi::create([
            'kelas_id' => $kelas->id,
            'guru_id' => $kelas->guru_id,
            'mapel' => $data['mapel'],
            'mulai_sesi' => now(),
            'status' => 'aktif',
        ]);

        return back()->with('success', 'Sesi mapel berhasil dibuka untuk kelas '.$kelas->nama_kelas.'.');
    }

    public function close(SesiAbsensi $sesiAbsensi): RedirectResponse
    {
        $user = Auth::user();
        abort_unless(in_array($user->role, ['admin', 'guru'], true), 403);
        abort_unless(filled($sesiAbsensi->mapel), 404);

        if ($user->role === 'guru') {
            abort_unless($user->guru && $sesiAbsensi->kelas->guru_id === $user->guru->id, 403);
        }

        abort_unless($sesiAbsensi->status === 'aktif', 404);
        $sesiAbsensi->update(['status' => 'selesai', 'selesai_sesi' => now()]);

        return back()->with('success', 'Sesi '.$sesiAbsensi->mapel.' telah ditutup.');
    }
}
