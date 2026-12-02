<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminGuruController extends Controller
{
    private function authorizeAdmin(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin',
            403
        );
    }

    // Menampilkan daftar guru
    public function index(Request $request)
    {
        $this->authorizeAdmin();

        $query = Guru::with('user');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nip', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where(
                            'username',
                            'like',
                            "%{$search}%"
                        );
                    });
            });
        }

        $guru = $query->latest()->paginate(10)->withQueryString();

        return view('admin.guru.index', compact('guru'));
    }

    // Form tambah guru
    public function create()
    {
        $this->authorizeAdmin();

        return view('admin.guru.create');
    }

    // Simpan guru dan akun login
    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'username' => 'required|string|max:60|unique:users,username',
            'nip' => 'required|string|max:18|unique:guru,nip',
            'nama' => 'required|string|max:60',
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'no_telp' => 'required|string|max:20',
            'alamat' => 'required|string|max:255',
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'username' => $validated['username'],
                'password' => $validated['nip'],
                'role' => 'guru',
                'password_changed_at' => null,
            ]);

            Guru::create([
                'user_id' => $user->id,
                'nip' => $validated['nip'],
                'nama' => $validated['nama'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'no_telp' => $validated['no_telp'],
                'alamat' => $validated['alamat'],
            ]);
        });

        return redirect()
            ->route('admin.guru.index')
            ->with('success', 'Data guru dan akun login berhasil dibuat. Password awal menggunakan NIP.');
    }

    // Form edit guru
    public function edit(Guru $guru)
    {
        $this->authorizeAdmin();

        $guru->load('user');

        return view('admin.guru.edit', compact('guru'));
    }

    // Update guru
    public function update(Request $request, Guru $guru)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'username' => [
                'required',
                'string',
                'max:60',
                Rule::unique('users', 'username')->ignore($guru->user_id),
            ],
            'nip' => [
                'required',
                'string',
                'max:18',
                Rule::unique('guru', 'nip')->ignore($guru->id),
            ],
            'nama' => 'required|string|max:60',
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'no_telp' => 'required|string|max:20',
            'alamat' => 'required|string|max:255',
        ]);

        DB::transaction(function () use ($validated, $guru) {
            $guru->user->update([
                'username' => $validated['username'],
            ]);

            $guru->update([
                'nip' => $validated['nip'],
                'nama' => $validated['nama'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'no_telp' => $validated['no_telp'],
                'alamat' => $validated['alamat'],
            ]);
        });

        return redirect()
            ->route('admin.guru.index')
            ->with('success', 'Data guru berhasil diperbarui.');
    }

    // Hapus guru
    public function destroy(Guru $guru)
    {
        $this->authorizeAdmin();

        // Guru yang masih memiliki kelas atau sesi tidak boleh dihapus.
        if ($guru->kelas()->exists() || $guru->sesiAbsensi()->exists()) {
            return redirect()
                ->route('admin.guru.index')
                ->with('error', 'Guru tidak dapat dihapus karena masih memiliki kelas atau riwayat sesi absensi.');
        }

        DB::transaction(function () use ($guru) {
            $user = $guru->user;

            $guru->delete();

            if ($user) {
                $user->delete();
            }
        });

        return redirect()
            ->route('admin.guru.index')
            ->with('success', 'Data guru berhasil dihapus.');
    }
}
