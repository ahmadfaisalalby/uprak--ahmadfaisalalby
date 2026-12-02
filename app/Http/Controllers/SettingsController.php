<?php

namespace App\Http\Controllers;

use App\Models\AttendanceSetting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function admin(): View
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $settings = AttendanceSetting::current();
        $holidays = DB::table('holidays')->orderBy('date')->get();
        $weekendHolidays = AttendanceSetting::weekendHolidaySettings();

        return view('admin.settings.index', compact('settings', 'holidays', 'weekendHolidays'));
    }

    public function teacher(): View
    {
        /** @var User $user */
        $user = Auth::user();
        abort_unless($user->role === 'guru', 403);

        $guru = $user->guru()->with('kelas')->firstOrFail();
        $settings = AttendanceSetting::current();

        return view('guru.settings.index', compact('guru', 'settings'));
    }

    public function updateSchedule(Request $request): RedirectResponse
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $validated = $request->validate([
            'jam_masuk' => ['required', 'date_format:H:i'],
            'batas_terlambat' => ['required', 'date_format:H:i'],
            'jam_pulang' => ['required', 'date_format:H:i'],
        ]);

        if (! ($validated['jam_masuk'] < $validated['batas_terlambat'] && $validated['batas_terlambat'] < $validated['jam_pulang'])) {
            throw ValidationException::withMessages([
                'jam_masuk' => 'Urutan jam harus: jam masuk, batas terlambat, lalu jam pulang.',
            ]);
        }

        $settings = AttendanceSetting::current();
        $settings->fill($validated)->save();

        return redirect()->route('admin.settings.index')->with('success', 'Jadwal absensi berhasil diperbarui.');
    }

    public function updateWeekendHolidays(Request $request): RedirectResponse
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $validated = $request->validate([
            'saturday_enabled' => ['required', 'boolean'],
            'sunday_enabled' => ['required', 'boolean'],
        ]);

        foreach ([
            'saturday_enabled' => 'holiday_saturday_enabled',
            'sunday_enabled' => 'holiday_sunday_enabled',
        ] as $input => $key) {
            DB::table('settings')->updateOrInsert(
                ['key' => $key],
                ['value' => (string) (int) $validated[$input]]
            );
        }

        return redirect()->route('admin.settings.index')->with('success', 'Pengaturan hari libur akhir pekan berhasil diperbarui.');
    }

    public function storeHoliday(Request $request): RedirectResponse
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $validated = $request->validate([
            'date' => ['required', 'date_format:Y-m-d', Rule::unique('holidays', 'date')],
            'name' => ['required', 'string', 'max:120'],
        ]);

        DB::table('holidays')->insert([
            ...$validated,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.settings.index')->with('success', 'Hari libur berhasil ditambahkan.');
    }

    public function updateHoliday(Request $request, int $holiday): RedirectResponse
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $holidayExists = DB::table('holidays')->where('id', $holiday)->exists();
        abort_unless($holidayExists, 404);

        $validated = $request->validate([
            'date' => ['required', 'date_format:Y-m-d', Rule::unique('holidays', 'date')->ignore($holiday)],
            'name' => ['required', 'string', 'max:120'],
        ]);

        DB::table('holidays')->where('id', $holiday)->update([
            ...$validated,
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.settings.index')->with('success', 'Hari libur berhasil diperbarui.');
    }

    public function destroyHoliday(int $holiday): RedirectResponse
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $deleted = DB::table('holidays')->where('id', $holiday)->delete();
        abort_unless($deleted > 0, 404);

        return redirect()->route('admin.settings.index')->with('success', 'Hari libur berhasil dihapus.');
    }

    public function updateAdminPassword(Request $request): RedirectResponse
    {
        $user = Auth::user();
        abort_unless($user->role === 'admin', 403);

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        DB::transaction(function () use ($user, $validated): void {
            $lockedUser = User::query()->lockForUpdate()->findOrFail($user->id);
            if (! Hash::check($validated['current_password'], $lockedUser->password)) {
                throw ValidationException::withMessages([
                    'current_password' => 'Password saat ini tidak cocok.',
                ]);
            }

            $lockedUser->password = $validated['password'];
            $lockedUser->save();
        });

        return redirect()->route('admin.settings.index')->with('success', 'Password admin berhasil diperbarui.');
    }
}
