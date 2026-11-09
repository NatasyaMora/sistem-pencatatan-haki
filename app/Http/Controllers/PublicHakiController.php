<?php

namespace App\Http\Controllers;

use App\Models\Faculty;
use App\Models\Haki;
use App\Models\JenisHaki;
use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicHakiController extends Controller
{
    /**
     * Filter dasar untuk HAKI yang boleh ditampilkan ke publik.
     */
    private function baseQuery(): Builder
    {
        $today = now('Asia/Jakarta')->toDateString();

        return Haki::query()
            ->where('status', 'aktif')
            ->where('is_public', true)
            ->whereNotNull('tanggal_kadaluarsa')
            ->whereDate('tanggal_kadaluarsa', '>=', $today);
    }

    /**
     * Menampilkan daftar HAKI publik.
     */
    public function index(Request $request): View
    {
        Haki::syncExpiredStatuses();

        // Parameter pencarian dan filter.
        $search = trim($request->query('search', ''));

        $jenisHakiId = $request->query('jenis_haki_id');
        $facultyId = $request->query('faculty_id');
        $studyProgramId = $request->query('study_program_id');

        // Validasi ID agar hanya menerima angka positif.
        $jenisHakiId = ctype_digit((string) $jenisHakiId)
            && (int) $jenisHakiId > 0
                ? (int) $jenisHakiId
                : null;

        $facultyId = ctype_digit((string) $facultyId)
            && (int) $facultyId > 0
                ? (int) $facultyId
                : null;

        $studyProgramId = ctype_digit((string) $studyProgramId)
            && (int) $studyProgramId > 0
                ? (int) $studyProgramId
                : null;

        // Pastikan pilihan filter tersedia dan berstatus aktif.
        if (
            $jenisHakiId !== null &&
            !JenisHaki::where('id', $jenisHakiId)
                ->where('status', 'aktif')
                ->exists()
        ) {
            $jenisHakiId = null;
        }

        if (
            $facultyId !== null &&
            !Faculty::where('id', $facultyId)
                ->where('status', 'aktif')
                ->exists()
        ) {
            $facultyId = null;
        }

        if (
            $studyProgramId !== null &&
            !StudyProgram::where('id', $studyProgramId)
                ->where('status', 'aktif')
                ->exists()
        ) {
            $studyProgramId = null;
        }

        // Tentukan filter yang akan diarahkan ketika halaman dibuka.
        $allowedFocus = [
            'jenis_haki_id',
            'faculty_id',
            'study_program_id',
        ];

        $focus = $request->query('focus');

        $focus = in_array($focus, $allowedFocus, true)
            ? $focus
            : null;

        // Query utama hanya mengambil HAKI yang memenuhi aturan publikasi.
        $query = $this->baseQuery()->with([
            'user:id,name',
            'jenisHaki:id,nama',
            'faculty:id,nama',
            'studyProgram:id,nama',
        ]);

        // Pencarian berdasarkan judul HAKI atau nama pemilik.
        if ($search !== '') {
            $query->where(function (Builder $q) use ($search) {
                $q->where('judul_haki', 'like', '%' . $search . '%')
                    ->orWhereHas('user', function (Builder $userQ) use ($search) {
                        $userQ->where('name', 'like', '%' . $search . '%');
                    });
            });
        }

        // Filter jenis HAKI.
        if ($jenisHakiId !== null) {
            $query->where('jenis_haki_id', $jenisHakiId);
        }

        // Filter fakultas.
        if ($facultyId !== null) {
            $query->where('faculty_id', $facultyId);
        }

        // Filter program studi.
        if ($studyProgramId !== null) {
            $query->where('study_program_id', $studyProgramId);
        }

        // Ambil data dengan pagination.
        $hakis = $query
            ->orderBy('tanggal_terbit', 'desc')
            ->paginate(15)
            ->withQueryString();

        // Data dropdown filter.
        $jenisOptions = JenisHaki::where('status', 'aktif')
            ->orderBy('nama')
            ->get(['id', 'nama']);

        $faculties = Faculty::where('status', 'aktif')
            ->orderBy('nama')
            ->get(['id', 'nama']);

        $studyPrograms = StudyProgram::where('status', 'aktif')
            ->orderBy('nama')
            ->get(['id', 'nama']);

        // Data pilihan filter yang sedang digunakan.
        $selectedJenis = $jenisHakiId
            ? $jenisOptions->firstWhere('id', $jenisHakiId)
            : null;

        $selectedFaculty = $facultyId
            ? $faculties->firstWhere('id', $facultyId)
            : null;

        $selectedStudyProgram = $studyProgramId
            ? $studyPrograms->firstWhere('id', $studyProgramId)
            : null;

        return view('public.haki.index', compact(
            'hakis',
            'search',
            'jenisHakiId',
            'facultyId',
            'studyProgramId',
            'jenisOptions',
            'faculties',
            'studyPrograms',
            'selectedJenis',
            'selectedFaculty',
            'selectedStudyProgram',
            'focus'
        ));
    }
}
