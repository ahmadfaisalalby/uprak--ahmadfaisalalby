<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole();
        }

        return view('auth.login');
    }

    public function showStudentLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectByRole();
        }

        return view('auth.student-login');
    }

    // Memproses login
    public function login(Request $request)
    {
        if ($request->filled('nama_siswa') || $request->filled('nis')) {
            $credentials = $request->validate([
                'nama_siswa' => ['required', 'string', 'max:100'],
                'nis' => ['required', 'string', 'max:30'],
            ]);

            $siswa = Siswa::query()
                ->where('nis', trim($credentials['nis']))
                ->whereRaw('LOWER(nama) = ?', [mb_strtolower(trim($credentials['nama_siswa']))])
                ->first();

            if (! $siswa) {
                throw ValidationException::withMessages([
                    'nis' => 'Nama siswa atau NIS tidak cocok dengan data yang terdaftar.',
                ]);
            }

            $user = DB::transaction(function () use ($siswa): User {
                $lockedSiswa = Siswa::query()->lockForUpdate()->findOrFail($siswa->id);
                $user = $lockedSiswa->user;

                if (! $user) {
                    $user = User::create([
                        'username' => 'siswa-'.$lockedSiswa->id.'-'.Str::lower(Str::random(12)),
                        'password' => Str::random(64),
                        'role' => 'siswa',
                    ]);

                    $lockedSiswa->user()->associate($user);
                    $lockedSiswa->save();
                }

                if ($user->role !== 'siswa') {
                    throw ValidationException::withMessages([
                        'nis' => 'Akun siswa belum dapat digunakan. Hubungi administrator sekolah.',
                    ]);
                }

                return $user;
            });

            Auth::login($user);
        } else {
            $credentials = $request->validate([
                'username' => ['required', 'string'],
                'password' => ['required', 'string'],
            ]);

            if (! Auth::attempt($credentials)) {
                throw ValidationException::withMessages([
                    'username' => 'Username atau password salah.',
                ]);
            }
        }

        $request->session()->regenerate();

        return $this->redirectByRole();
    }

    // Redirect berdasarkan role
    private function redirectByRole()
    {
        $user = Auth::user();

        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'guru' => redirect()->route('guru.dashboard'),
            'orang_tua' => redirect()->route('orangtua.dashboard'),
            'siswa' => redirect()->route('absensi.mapel'),
            default => abort(403, 'Role pengguna tidak dikenali.'),
        };
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Berhasil logout.');
    }

    // Menampilkan halaman ganti password akun non-admin satu kali.
    public function showChangePassword()
    {
        $user = Auth::user();

        if (! in_array($user->role, ['guru', 'siswa', 'orang_tua'], true)) {
            abort(403);
        }

        if ($user->password_changed_at !== null) {
            return redirect()->route($this->homeRouteFor($user->role))
                ->with('error', 'Kesempatan mengganti password sudah digunakan.');
        }

        return view('auth.change-password');
    }

    // Memproses ganti password satu kali untuk guru, orang tua, atau akun siswa lama.
    public function changePassword(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        if (! in_array($user->role, ['guru', 'siswa', 'orang_tua'], true)) {
            abort(403);
        }

        if ($user->password_changed_at !== null) {
            return redirect()->route($this->homeRouteFor($user->role))
                ->with('error', 'Kesempatan mengganti password sudah digunakan.');
        }

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $passwordChanged = DB::transaction(function () use ($user, $validated): bool {
            $lockedUser = User::query()->lockForUpdate()->findOrFail($user->id);

            if ($lockedUser->password_changed_at !== null) {
                return false;
            }

            if (! Hash::check($validated['current_password'], $lockedUser->password)) {
                throw ValidationException::withMessages([
                    'current_password' => 'Password saat ini tidak cocok.',
                ]);
            }

            $lockedUser->password = $validated['password'];
            $lockedUser->password_changed_at = now();
            $lockedUser->save();

            return true;
        });

        return redirect()->route($this->homeRouteFor($user->role))
            ->with($passwordChanged ? 'success' : 'error', $passwordChanged
                ? 'Password berhasil diganti. Kesempatan mengganti password sudah digunakan.'
                : 'Kesempatan mengganti password sudah digunakan.');
    }

    private function homeRouteFor(string $role): string
    {
        return match ($role) {
            'guru' => 'guru.dashboard',
            'orang_tua' => 'orangtua.dashboard',
            'siswa' => 'absensi.mapel',
            default => 'admin.dashboard',
        };
    }
}
