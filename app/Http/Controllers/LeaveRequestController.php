<?php

namespace App\Http\Controllers;

use App\Models\LeaveAttachment;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class LeaveRequestController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        /** @var User $parent */
        $parent = Auth::user();
        abort_unless($parent->role === 'orang_tua', 403);

        $validated = $request->validate([
            'student_id' => ['required', 'integer'],
            'type' => ['required', Rule::in(['izin', 'sakit'])],
            'start_date' => ['required', 'date_format:Y-m-d'],
            'end_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:start_date'],
            'reason' => ['required', 'string', 'max:5000'],
            'facility_name' => ['nullable', 'string', 'max:160', Rule::requiredIf($request->input('type') === 'sakit')],
            'facility_area' => ['nullable', 'string', 'max:120', Rule::requiredIf($request->input('type') === 'sakit')],
            'submitted_by' => ['required', 'string', 'max:120'],
            'surat_foto' => ['required_without:surat_file', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'surat_file' => ['required_without:surat_foto', 'nullable', 'file', 'mimes:pdf', 'max:5120'],
            'pendukung_foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'pendukung_file' => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
        ]);

        $student = $parent->anak()->whereKey($validated['student_id'])->firstOrFail();
        $uploads = [];

        foreach ([
            'surat_foto' => 'surat',
            'surat_file' => 'surat',
            'pendukung_foto' => 'pendukung',
            'pendukung_file' => 'pendukung',
        ] as $field => $kind) {
            $file = $request->file($field);

            if ($file instanceof UploadedFile) {
                $uploads[] = ['file' => $file, 'kind' => $kind];
            }
        }

        $storedPaths = [];

        try {
            DB::transaction(function () use ($student, $validated, $uploads, &$storedPaths): void {
                $leaveRequest = $student->leaveRequests()->create([
                    'type' => $validated['type'],
                    'start_date' => $validated['start_date'],
                    'end_date' => $validated['end_date'],
                    'reason' => trim($validated['reason']),
                    'facility_name' => $validated['type'] === 'sakit' ? trim($validated['facility_name']) : null,
                    'facility_area' => $validated['type'] === 'sakit' ? trim($validated['facility_area']) : null,
                    'submitted_by' => trim($validated['submitted_by']),
                    'status' => 'menunggu',
                ]);

                foreach ($uploads as $upload) {
                    $file = $upload['file'];
                    $path = $file->store('leave-attachments', 'local');

                    if (! is_string($path)) {
                        throw new \RuntimeException('Lampiran gagal disimpan. Silakan coba unggah kembali.');
                    }

                    $storedPaths[] = $path;
                    $mime = $file->getMimeType();
                    $imageSize = str_starts_with($mime, 'image/')
                        ? getimagesize($file->getRealPath())
                        : false;
                    $sha256 = hash_file('sha256', $file->getRealPath());

                    if (! is_string($sha256)) {
                        throw new \RuntimeException('Lampiran gagal diverifikasi. Silakan unggah kembali.');
                    }

                    $leaveRequest->attachments()->create([
                        'kind' => $upload['kind'],
                        'path' => $path,
                        'original_name' => mb_substr($file->getClientOriginalName(), 0, 200),
                        'mime' => $mime,
                        'size' => (int) $file->getSize(),
                        'width' => is_array($imageSize) ? min((int) $imageSize[0], 65535) : null,
                        'height' => is_array($imageSize) ? min((int) $imageSize[1], 65535) : null,
                        'sha256' => $sha256,
                    ]);
                }
            });
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($storedPaths);

            throw $exception;
        }

        return redirect()->route('orangtua.perizinan.index')
            ->with('success', 'Pengajuan perizinan berhasil dikirim dan menunggu verifikasi.');
    }

    public function index(Request $request): View
    {
        /** @var User $user */
        $user = Auth::user();
        $expectedRole = $request->routeIs('admin.perizinan.*') ? 'admin' : 'guru';
        abort_unless($user->role === $expectedRole, 403);

        $filters = $request->validate([
            'type' => ['nullable', Rule::in(['izin', 'sakit'])],
            'status' => ['nullable', Rule::in(['menunggu', 'diterima', 'ditolak'])],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $query = LeaveRequest::query()->with(['siswa.kelas', 'attachments', 'reviewer']);

        if ($user->role === 'guru') {
            $guru = $user->guru;
            abort_if(! $guru, 403, 'Data guru tidak ditemukan.');
            $kelasIds = $guru->kelas()->pluck('id');
            $query->whereHas('siswa', fn ($studentQuery) => $studentQuery->whereIn('kelas_id', $kelasIds));
        }

        if (! empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['from'])) {
            $query->whereDate('end_date', '>=', $filters['from']);
        }

        if (! empty($filters['to'])) {
            $query->whereDate('start_date', '<=', $filters['to']);
        }

        $leaveRequests = $query->latest()->paginate(15)->withQueryString();
        $view = $user->role === 'admin' ? 'admin.perizinan.index' : 'guru.perizinan.index';

        return view($view, compact('leaveRequests', 'filters'));
    }

    public function review(Request $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $expectedRole = $request->routeIs('admin.perizinan.*') ? 'admin' : 'guru';
        abort_unless($user->role === $expectedRole, 403);
        $this->authorizeReviewer($user, $leaveRequest);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['diterima', 'ditolak'])],
            'review_note' => ['nullable', 'string', 'max:300', Rule::requiredIf($request->input('status') === 'ditolak')],
        ]);

        $wasReviewed = DB::transaction(function () use ($leaveRequest, $user, $validated): bool {
            $lockedRequest = LeaveRequest::query()->lockForUpdate()->findOrFail($leaveRequest->id);

            if ($lockedRequest->status !== 'menunggu') {
                return false;
            }

            $lockedRequest->update([
                'status' => $validated['status'],
                'reviewed_by' => $user->id,
                'reviewed_at' => now(),
                'review_note' => filled($validated['review_note'] ?? null) ? trim($validated['review_note']) : null,
            ]);

            return true;
        });

        return back()->with($wasReviewed ? 'success' : 'error', $wasReviewed
            ? 'Pengajuan perizinan berhasil diperbarui.'
            : 'Pengajuan ini sudah pernah diverifikasi.');
    }

    public function checkFacility(Request $request, LeaveRequest $leaveRequest): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $expectedRole = $request->routeIs('admin.perizinan.*') ? 'admin' : 'guru';
        abort_unless($user->role === $expectedRole, 403);
        $this->authorizeReviewer($user, $leaveRequest);
        abort_unless($leaveRequest->type === 'sakit' && $leaveRequest->status === 'menunggu', 404);

        abort_if(blank(config('services.google_places.api_key')), 503, 'Pengecekan Google Maps belum tersedia. Lanjutkan pemeriksaan secara manual.');

        try {
            $response = Http::connectTimeout(3)
                ->timeout(6)
                ->withHeaders([
                    'X-Goog-Api-Key' => config('services.google_places.api_key'),
                    'X-Goog-FieldMask' => 'places.displayName,places.formattedAddress,places.types',
                ])
                ->post('https://places.googleapis.com/v1/places:searchText', [
                    'textQuery' => $leaveRequest->facility_name.' '.$leaveRequest->facility_area,
                    'maxResultCount' => 5,
                    'languageCode' => 'id',
                    'regionCode' => 'ID',
                ]);
        } catch (ConnectionException) {
            return response()->json([
                'message' => 'Google Maps tidak dapat dihubungi. Coba lagi atau lanjutkan pemeriksaan secara manual.',
            ], 503);
        }

        if (! $response->successful()) {
            return response()->json([
                'message' => 'Pengecekan Google Maps gagal. Coba lagi atau lanjutkan pemeriksaan secara manual.',
            ], 503);
        }

        return response()->json([
            'places' => collect($response->json('places', []))
                ->take(5)
                ->map(fn (array $place): array => [
                    'name' => data_get($place, 'displayName.text', 'Nama tidak tersedia'),
                    'address' => $place['formattedAddress'] ?? 'Alamat tidak tersedia',
                    'types' => array_slice($place['types'] ?? [], 0, 3),
                ])
                ->values(),
        ]);
    }

    public function attachment(Request $request, LeaveAttachment $leaveAttachment): BinaryFileResponse
    {
        $leaveRequest = $leaveAttachment->leaveRequest()->with('siswa')->firstOrFail();
        /** @var User $user */
        $user = $request->user();
        $this->authorizeAttachment($user, $leaveRequest);

        abort_unless(Storage::disk('local')->exists($leaveAttachment->path), 404);

        return response()->file(Storage::disk('local')->path($leaveAttachment->path), [
            'Content-Type' => $leaveAttachment->mime,
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function authorizeReviewer(User $user, LeaveRequest $leaveRequest): void
    {
        if ($user->role === 'admin') {
            return;
        }

        $guru = $user->guru;
        abort_unless(
            $user->role === 'guru'
                && $guru
                && $guru->kelas()->whereKey($leaveRequest->siswa()->value('kelas_id'))->exists(),
            403
        );
    }

    private function authorizeAttachment(User $user, LeaveRequest $leaveRequest): void
    {
        if ($user->role === 'admin') {
            return;
        }

        $student = $leaveRequest->siswa;

        if ($user->role === 'orang_tua') {
            abort_unless($student->orang_tua_user_id === $user->id, 403);

            return;
        }

        $guru = $user->guru;
        abort_unless(
            $user->role === 'guru'
                && $guru
                && $guru->kelas()->whereKey($student->kelas_id)->exists(),
            403
        );
    }
}
