<?php

namespace App\Http\Controllers;

use App\Models\AbsensiHarian;
use App\Models\AttendanceSetting;
use App\Models\LeaveRequest;
use App\Models\User;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrangTuaController extends Controller
{
    public function dashboard(): View
    {
        $user = $this->parentUser();

        $anak = $user->anak()
            ->with('kelas')
            ->get();

        $tanggalAwalBulan = today()->startOfMonth();
        $tanggalHariIni = today();
        $studentIds = $anak->modelKeys();
        $absensiBulanIni = AbsensiHarian::query()
            ->whereIn('siswa_id', $studentIds)
            ->whereBetween('tanggal', [$tanggalAwalBulan->toDateString(), $tanggalHariIni->toDateString()])
            ->get(['siswa_id', 'tanggal', 'status']);

        $ringkasanAbsensi = [
            'hadir' => 0,
            'terlambat' => 0,
            'izin' => 0,
            'sakit' => 0,
            'alpa' => 0,
        ];

        foreach ($absensiBulanIni as $absensi) {
            if (array_key_exists($absensi->status, $ringkasanAbsensi)) {
                $ringkasanAbsensi[$absensi->status]++;
            }
        }

        $absensiBerdasarkanSiswaTanggal = $absensiBulanIni->keyBy(
            fn (AbsensiHarian $absensi): string => $absensi->siswa_id.'|'.$absensi->tanggal->toDateString()
        );
        $pengajuanBulanIni = LeaveRequest::query()
            ->whereIn('student_id', $studentIds)
            ->whereIn('status', ['menunggu', 'diterima'])
            ->whereDate('start_date', '<=', $tanggalHariIni->toDateString())
            ->whereDate('end_date', '>=', $tanggalAwalBulan->toDateString())
            ->get(['student_id', 'type', 'status', 'start_date', 'end_date']);
        $tanggalLibur = DB::table('holidays')
            ->whereBetween('date', [$tanggalAwalBulan->toDateString(), $tanggalHariIni->toDateString()])
            ->pluck('date')
            ->map(fn ($tanggal): string => (string) $tanggal)
            ->flip();
        $liburAkhirPekan = AttendanceSetting::weekendHolidaySettings();

        foreach ($studentIds as $studentId) {
            foreach (CarbonPeriod::create($tanggalAwalBulan, $tanggalHariIni) as $tanggal) {
                $tanggalString = $tanggal->toDateString();
                $attendanceKey = $studentId.'|'.$tanggalString;

                if ($absensiBerdasarkanSiswaTanggal->has($attendanceKey)) {
                    continue;
                }

                $isWeekendHoliday = ($tanggal->isSaturday() && $liburAkhirPekan['saturday'])
                    || ($tanggal->isSunday() && $liburAkhirPekan['sunday']);

                if ($tanggalLibur->has($tanggalString) || $isWeekendHoliday) {
                    continue;
                }

                $pengajuan = $pengajuanBulanIni->first(fn (LeaveRequest $leaveRequest): bool => (int) $leaveRequest->student_id === (int) $studentId
                    && $leaveRequest->start_date->toDateString() <= $tanggalString
                    && $leaveRequest->end_date->toDateString() >= $tanggalString
                );

                if ($pengajuan?->status === 'diterima' && array_key_exists($pengajuan->type, $ringkasanAbsensi)) {
                    $ringkasanAbsensi[$pengajuan->type]++;

                    continue;
                }

                if ($pengajuan?->status !== 'menunggu' && ! $tanggal->isToday()) {
                    $ringkasanAbsensi['alpa']++;
                }
            }
        }

        return view('orangtua.dashboard', compact(
            'anak',
            'ringkasanAbsensi',
            'tanggalAwalBulan',
            'tanggalHariIni',
        ));
    }

    public function attendanceHistory(): View
    {
        $anak = $this->parentUser()->anak()->with('kelas')->get();
        $absensiHarian = AbsensiHarian::query()
            ->whereIn('siswa_id', $anak->modelKeys())
            ->with('siswa.kelas')
            ->latest('tanggal')
            ->latest('waktu_masuk')
            ->paginate(20)
            ->withQueryString();

        return view('orangtua.absensi', compact('anak', 'absensiHarian'));
    }

    public function leaveHistory(): View
    {
        $anak = $this->parentUser()->anak()->with('kelas')->get();
        $leaveRequests = LeaveRequest::query()
            ->whereIn('student_id', $anak->modelKeys())
            ->with(['siswa.kelas', 'attachments'])
            ->latest()
            ->paginate(15)
            ->withQueryString();
        $namaPengirim = old('submitted_by', $anak->first()?->nama_ortu ?? '');

        return view('orangtua.perizinan', compact('anak', 'leaveRequests', 'namaPengirim'));
    }

    private function parentUser(): User
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            abort(403);
        }

        abort_unless($user->role === 'orang_tua', 403);

        return $user;
    }
}
