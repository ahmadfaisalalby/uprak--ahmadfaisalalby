<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AdminKelasController extends Controller
{
    private function authorizeAdmin(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin',
            403
        );
    }

    // Menampilkan daftar kelas
    public function index(Request $request)
    {
        $this->authorizeAdmin();

        $query = Kelas::with('guru');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where('nama_kelas', 'like', "%{$search}%")
                ->orWhereHas('guru', function ($guruQuery) use ($search) {
                    $guruQuery->where('nama', 'like', "%{$search}%");
                });
        }

        $kelas = $query->orderBy('nama_kelas')
            ->paginate(10)
            ->withQueryString();

        return view('admin.kelas.index', compact('kelas'));
    }

    // Form tambah kelas
    public function create()
    {
        $this->authorizeAdmin();

        $guru = Guru::orderBy('nama')->get();

        return view('admin.kelas.create', compact('guru'));
    }

    // Simpan kelas
    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'nama_kelas' => 'required|string|max:50|unique:kelas,nama_kelas',
            'guru_id' => 'nullable|exists:guru,id',
        ]);

        Kelas::create($validated);

        return redirect()
            ->route('admin.kelas.index')
            ->with('success', 'Data kelas berhasil ditambahkan.');
    }

    // Form edit kelas
    public function edit(Kelas $kelas)
    {
        $this->authorizeAdmin();

        $guru = Guru::orderBy('nama')->get();

        return view('admin.kelas.edit', compact('kelas', 'guru'));
    }

    // Update kelas
    public function update(Request $request, Kelas $kelas)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'nama_kelas' => [
                'required',
                'string',
                'max:50',
                Rule::unique('kelas', 'nama_kelas')->ignore($kelas->id),
            ],
            'guru_id' => 'nullable|exists:guru,id',
        ]);

        $kelas->update($validated);

        return redirect()
            ->route('admin.kelas.index')
            ->with('success', 'Data kelas berhasil diperbarui.');
    }

    // Hapus kelas
    public function destroy(Kelas $kelas)
    {
        $this->authorizeAdmin();

        if ($kelas->siswa()->exists() || $kelas->sesiAbsensi()->exists()) {
            return redirect()
                ->route('admin.kelas.index')
                ->with('error', 'Kelas tidak dapat dihapus karena masih memiliki siswa atau riwayat sesi absensi.');
        }

        $kelas->delete();

        return redirect()
            ->route('admin.kelas.index')
            ->with('success', 'Data kelas berhasil dihapus.');
    }
}