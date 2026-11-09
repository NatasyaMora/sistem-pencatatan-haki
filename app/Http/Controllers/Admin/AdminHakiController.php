<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateHakiRequest;
use App\Models\Haki;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class AdminHakiController extends Controller
{
    /**
     * Menampilkan daftar seluruh HAKI.
     */
    public function index(Request $request): View
    {
        Haki::syncExpiredStatuses();

        $search = $request->query('search');
        $jenis = $request->query('jenis');
        $tahun = $request->query('tahun');
        $verificationStatus = $request->query('verification_status');

        $query = Haki::with('user');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('judul_haki', 'like', '%' . $search . '%')
                    ->orWhere('nomor_sertifikat', 'like', '%' . $search . '%')
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', '%' . $search . '%')
                            ->orWhere('identity_number', 'like', '%' . $search . '%');
                    });
            });
        }

        if (!empty($jenis)) {
            $query->where('jenis_haki', $jenis);
        }

        if (!empty($tahun)) {
            $query->where('tahun', $tahun);
        }

        // Filter berdasarkan status verifikasi.
        $allowedVerificationStatuses = [
            'menunggu',
            'disetujui',
            'ditolak',
        ];

        if (
            in_array(
                $verificationStatus,
                $allowedVerificationStatuses,
                true
            )
        ) {
            $query->where(
                'verification_status',
                $verificationStatus
            );
        } else {
            $verificationStatus = null;
        }

        $tahunList = Haki::select('tahun')
            ->distinct()
            ->whereNotNull('tahun')
            ->orderBy('tahun', 'desc')
            ->pluck('tahun');

        $jenisOptions = [
            'Hak Cipta',
            'Paten',
            'Merek',
            'Desain Industri',
            'Rahasia Dagang',
            'Indikasi Geografis',
            'Lainnya',
        ];

        $hakis = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.haki.index', compact(
            'hakis',
            'search',
            'jenis',
            'tahun',
            'verificationStatus',
            'tahunList',
            'jenisOptions'
        ));
    }

    /**
     * Menampilkan detail HAKI.
     */
    public function show(Haki $haki): View
    {
        Haki::syncExpiredStatuses();

        $haki->refresh();
        $haki->load([
            'user',
            'jenisHaki',
            'faculty',
            'studyProgram',
        ]);

        return view('admin.haki.show', compact('haki'));
    }

    /**
     * Menampilkan sertifikat secara privat untuk Admin.
     */
    public function certificate(Haki $haki): BinaryFileResponse
    {
        $path = $haki->file_sertifikat;

        $isAllowedPath = is_string($path)
            && str_starts_with($path, 'certificates/')
            && !str_contains($path, '..')
            && !str_contains($path, '\\')
            && !str_contains($path, "\0");

        if (
            !$isAllowedPath ||
            !Storage::disk('local')->exists($path)
        ) {
            throw new NotFoundHttpException(
                'File sertifikat tidak ditemukan.'
            );
        }

        $mimeType = Storage::disk('local')->mimeType($path);

        $allowedMimeTypes = [
            'application/pdf',
            'image/jpeg',
            'image/png',
        ];

        if (!in_array($mimeType, $allowedMimeTypes, true)) {
            throw new NotFoundHttpException(
                'Format sertifikat tidak diizinkan.'
            );
        }

        return response()->file(
            Storage::disk('local')->path($path),
            [
                'Content-Type' => $mimeType,
                'Content-Disposition' => 'inline; filename="' .
                    basename($path) . '"',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    /**
     * Menampilkan form edit HAKI.
     */
    public function edit(Haki $haki): View
    {
        Haki::syncExpiredStatuses();

        $haki->refresh();
        $haki->load('user');

        $jenisOptions = [
            'Hak Cipta',
            'Paten',
            'Merek',
            'Desain Industri',
            'Rahasia Dagang',
            'Indikasi Geografis',
            'Lainnya',
        ];

        return view('admin.haki.edit', compact(
            'haki',
            'jenisOptions'
        ));
    }

    /**
     * Memperbarui data HAKI.
     */
    public function update(
        UpdateHakiRequest $request,
        Haki $haki
    ): RedirectResponse {
        $validated = $request->validated();
        $today = now('Asia/Jakarta')->toDateString();

        $updateData = [
            'judul_haki' => $validated['judul_haki'],
            'jenis_haki' => $validated['jenis_haki'],
            'nomor_sertifikat' => $validated['nomor_sertifikat'],
            'tanggal_terbit' => $validated['tanggal_terbit'],
            'tanggal_kadaluarsa' => $validated['tanggal_kadaluarsa'],
            'tahun' => $validated['tahun'],
            'deskripsi' => $validated['deskripsi'] ?? null,
        ];

        if ($validated['tanggal_kadaluarsa'] < $today) {
            $updateData['status'] = 'nonaktif';
            $updateData['is_public'] = false;
        }

        $oldFilePath = $haki->file_sertifikat;
        $newFilePath = null;

        if ($request->hasFile('file_sertifikat')) {
            $newFilePath = $request->file('file_sertifikat')
                ->store('certificates', 'local');

            if (!$newFilePath) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'file_sertifikat' =>
                            'Sertifikat gagal disimpan. Silakan coba kembali.',
                    ]);
            }

            $updateData['file_sertifikat'] = $newFilePath;
        }

        try {
            $haki->update($updateData);
        } catch (Throwable $exception) {
            if ($newFilePath !== null) {
                Storage::disk('local')->delete($newFilePath);
            }

            throw $exception;
        }

        if (
            $newFilePath !== null &&
            $oldFilePath &&
            $oldFilePath !== $newFilePath
        ) {
            $this->deleteOldCertificate($oldFilePath);
        }

        return redirect()
            ->route('admin.haki.show', $haki)
            ->with('success', 'Data HAKI berhasil diperbarui.');
    }

    /**
     * Menyetujui pengajuan HAKI.
     */
    public function approve(Haki $haki): RedirectResponse
    {
        $today = now('Asia/Jakarta')->toDateString();

        $isValid = $haki->tanggal_kadaluarsa
            && $haki->tanggal_kadaluarsa->toDateString() >= $today;

        $isActive = $haki->status === 'aktif';

        $haki->update([
            'verification_status' => 'disetujui',
            'verified_by' => auth()->id(),
            'verified_at' => now('Asia/Jakarta'),
            'rejection_reason' => null,
            'is_public' => $isActive && $isValid,
        ]);

        return back()->with(
            'success',
            $isActive && $isValid
                ? 'Pengajuan HAKI berhasil disetujui dan dipublikasikan.'
                : 'Pengajuan HAKI berhasil disetujui, tetapi belum dapat dipublikasikan karena status atau masa berlakunya.'
        );
    }

    /**
     * Menolak pengajuan HAKI.
     */
    public function reject(Request $request, Haki $haki): RedirectResponse
    {
        $validated = $request->validate([
            'rejection_reason' => [
                'required',
                'string',
                'max:2000',
            ],
        ], [
            'rejection_reason.required' =>
                'Alasan penolakan wajib diisi.',
            'rejection_reason.max' =>
                'Alasan penolakan maksimal 2000 karakter.',
        ]);

        $haki->update([
            'verification_status' => 'ditolak',
            'verified_by' => auth()->id(),
            'verified_at' => now('Asia/Jakarta'),
            'rejection_reason' => $validated['rejection_reason'],
            'is_public' => false,
        ]);

        return back()->with(
            'success',
            'Pengajuan HAKI berhasil ditolak.'
        );
    }

    /**
     * Mengubah status aktif / nonaktif HAKI.
     */
    public function toggleStatus(Haki $haki): RedirectResponse
    {
        if ($haki->status === 'aktif') {
            $haki->update([
                'status' => 'nonaktif',
                'is_public' => false,
            ]);

            return back()->with(
                'success',
                "Status HAKI '{$haki->judul_haki}' berhasil dinonaktifkan."
            );
        }

        return $this->activate($haki);
    }

    /**
     * Mengaktifkan HAKI yang sudah disetujui dan belum kedaluwarsa.
     */
    public function activate(Haki $haki): RedirectResponse
    {
        if ($haki->verification_status !== 'disetujui') {
            return back()->with(
                'error',
                'HAKI harus disetujui terlebih dahulu sebelum dapat diaktifkan.'
            );
        }

        $today = now('Asia/Jakarta')->toDateString();

        if (
            empty($haki->tanggal_kadaluarsa) ||
            $haki->tanggal_kadaluarsa->toDateString() < $today
        ) {
            return back()->with(
                'error',
                'HAKI yang sudah kedaluwarsa atau belum memiliki tanggal kedaluwarsa tidak dapat diaktifkan.'
            );
        }

        $haki->update([
            'status' => 'aktif',
            'is_public' => true,
        ]);

        return back()->with(
            'success',
            "Status HAKI '{$haki->judul_haki}' berhasil diaktifkan."
        );
    }

    /**
     * Menonaktifkan HAKI.
     */
    public function deactivate(Haki $haki): RedirectResponse
    {
        $haki->update([
            'status' => 'nonaktif',
            'is_public' => false,
        ]);

        return back()->with(
            'success',
            "Status HAKI '{$haki->judul_haki}' berhasil dinonaktifkan."
        );
    }

    /**
     * Menghapus berkas lama dari disk lokal dan publik.
     */
    private function deleteOldCertificate(string $path): void
    {
        $allowed = str_starts_with($path, 'certificates/')
            && !str_contains($path, '..')
            && !str_contains($path, '\\')
            && !str_contains($path, "\0");

        if (!$allowed) {
            return;
        }

        Storage::disk('local')->delete($path);
        Storage::disk('public')->delete($path);
    }
}
