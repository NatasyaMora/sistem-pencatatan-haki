<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail HAKI - HAKIKU</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }

        .navbar-custom {
            background-color: #ffffff;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
        }

        .admin-banner {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #ffffff;
            border-radius: 1rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .card-custom {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            background: #ffffff;
        }

        .info-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.25rem;
        }

        .info-value {
            font-size: 1rem;
            font-weight: 600;
            color: #0f172a;
        }

        .verification-card {
            border-left: 4px solid #f59e0b;
        }

        .certificate-preview {
            width: 100%;
            min-height: 500px;
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            background: #f8fafc;
        }

        .section-heading {
            font-weight: 700;
            color: #2563eb;
        }
    </style>
</head>

<body class="d-flex flex-column min-vh-100">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary d-flex align-items-center gap-2" href="{{ url('/') }}">
            <i class="bi bi-shield-check fs-3"></i>
            <span>HAKIKU</span>
            <span class="badge bg-danger rounded-pill fs-6 fw-normal ms-1">Admin</span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link text-secondary" href="{{ url('/') }}">Dashboard Publik</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-secondary" href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active fw-semibold" href="{{ route('admin.haki.index') }}">Kelola HAKI</a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-3">
                <span class="small fw-semibold text-secondary">
                    <i class="bi bi-person-badge-fill text-danger me-1"></i>
                    {{ auth()->user()->name }}
                </span>

                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

<main class="container my-4">

    <!-- Flash Alerts -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 rounded-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 rounded-3 mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger border-0 rounded-3 mb-4">
            <div class="fw-bold mb-2">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                Periksa kembali data berikut:
            </div>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Header Banner -->
    <div class="card admin-banner p-4 mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div>
                <h2 class="fw-bold mb-1">Detail HAKI</h2>
                <p class="text-white-50 mb-0">
                    Informasi lengkap Kekayaan Intelektual dan data pemilik terdaftar.
                </p>
            </div>

            <div class="d-flex flex-wrap gap-2">

                @if($haki->verification_status === 'disetujui')
                    @if($haki->status === 'aktif')
                        <form action="{{ route('admin.haki.toggle-status', $haki) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-danger rounded-pill px-4 py-2 fw-semibold">
                                <i class="bi bi-power me-1"></i> Nonaktifkan
                            </button>
                        </form>
                    @else
                        @php
                            $canActivate = $haki->tanggal_kadaluarsa
                                && $haki->tanggal_kadaluarsa->toDateString()
                                    >= now('Asia/Jakarta')->toDateString();
                        @endphp

                        @if($canActivate)
                            <form action="{{ route('admin.haki.toggle-status', $haki) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success rounded-pill px-4 py-2 fw-semibold">
                                    <i class="bi bi-check-circle me-1"></i> Aktifkan
                                </button>
                            </form>
                        @else
                            <button type="button"
                                class="btn btn-secondary rounded-pill px-4 py-2 fw-semibold"
                                disabled
                                title="Masa berlaku sudah kedaluwarsa atau belum tersedia">
                                <i class="bi bi-slash-circle me-1"></i> Aktifkan
                            </button>
                        @endif
                    @endif
                @endif

                <a href="{{ route('admin.haki.edit', $haki) }}"
                    class="btn btn-warning rounded-pill px-4 py-2 fw-semibold">
                    <i class="bi bi-pencil-square me-1"></i> Edit
                </a>

                <a href="{{ route('admin.haki.index') }}"
                    class="btn btn-outline-light rounded-pill px-4 py-2 fw-semibold">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    <!-- Informasi Verifikasi -->
    <div class="card card-custom verification-card p-4 mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between gap-3">
            <div>
                <h5 class="fw-bold mb-2">
                    <i class="bi bi-shield-check text-primary me-2"></i>
                    Verifikasi HAKI
                </h5>

                <p class="text-secondary mb-2">
                    Status pemeriksaan data dan sertifikat HAKI oleh Admin.
                </p>

                @if($haki->verification_status === 'disetujui')
                    <span class="badge bg-success px-3 py-2 fs-6">
                        <i class="bi bi-check-circle-fill me-1"></i> Disetujui
                    </span>
                @elseif($haki->verification_status === 'ditolak')
                    <span class="badge bg-danger px-3 py-2 fs-6">
                        <i class="bi bi-x-circle-fill me-1"></i> Ditolak
                    </span>
                @else
                    <span class="badge bg-warning text-dark px-3 py-2 fs-6">
                        <i class="bi bi-clock-fill me-1"></i> Menunggu Verifikasi
                    </span>
                @endif

                @if($haki->verified_at)
                    <div class="small text-secondary mt-3">
                        <i class="bi bi-calendar-check me-1"></i>
                        Diverifikasi pada:
                        <strong>{{ $haki->verified_at->timezone('Asia/Jakarta')->format('d F Y, H:i') }} WIB</strong>
                    </div>
                @endif

                @if($haki->verification_status === 'ditolak' && $haki->rejection_reason)
                    <div class="alert alert-danger mt-3 mb-0">
                        <div class="fw-bold mb-1">Alasan Penolakan</div>
                        <div style="white-space: pre-line;">{{ $haki->rejection_reason }}</div>
                    </div>
                @endif
            </div>
        </div>

        @if($haki->verification_status === 'menunggu')
            <hr class="my-4">

            <div class="d-flex flex-column flex-md-row gap-2">
                <form action="{{ route('admin.haki.approve', $haki) }}"
                    method="POST"
                    onsubmit="return confirm('Apakah kamu yakin ingin menyetujui data HAKI ini?');">
                    @csrf
                    <button type="submit" class="btn btn-success rounded-pill px-4">
                        <i class="bi bi-check-circle-fill me-1"></i>
                        Setujui Pengajuan
                    </button>
                </form>

                <button type="button"
                    class="btn btn-outline-danger rounded-pill px-4"
                    data-bs-toggle="modal"
                    data-bs-target="#rejectModal">
                    <i class="bi bi-x-circle-fill me-1"></i>
                    Tolak Pengajuan
                </button>
            </div>
        @endif
    </div>

    <div class="row g-4 mb-4">

        <!-- Informasi HAKI -->
        <div class="col-lg-8">

            <div class="card card-custom p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom">
                    <h5 class="fw-bold mb-0 text-primary">
                        <i class="bi bi-journal-bookmark-fill me-2"></i>
                        Informasi HAKI
                    </h5>

                    <div class="d-flex flex-wrap align-items-center gap-2">
                        @if($haki->status === 'aktif')
                            <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle px-3 py-2 fs-6">
                                Aktif
                            </span>
                        @else
                            <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary-subtle px-3 py-2 fs-6">
                                Nonaktif
                            </span>
                        @endif

                        @if($haki->is_public)
                            <span class="badge bg-success px-3 py-2 fs-6">
                                <i class="bi bi-globe2 me-1"></i> Publik
                            </span>
                        @else
                            <span class="badge bg-secondary px-3 py-2 fs-6">
                                <i class="bi bi-lock-fill me-1"></i> Privat
                            </span>
                        @endif
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-12">
                        <div class="info-label">Judul HAKI</div>
                        <div class="info-value fs-5 text-dark">{{ $haki->judul_haki }}</div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-label">Jenis HAKI</div>
                        <div class="info-value">
                            <span class="badge bg-light text-dark border p-2 fw-semibold">
                                {{ $haki->jenis_haki }}
                            </span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-label">Nomor Sertifikat</div>
                        <div class="info-value text-secondary font-monospace">
                            {{ $haki->nomor_sertifikat ?? '-' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-label">Tanggal Terbit</div>
                        <div class="info-value text-secondary">
                            {{ $haki->tanggal_terbit ? $haki->tanggal_terbit->format('d F Y') : '-' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-label">Tanggal Kedaluwarsa</div>
                        <div class="info-value text-secondary">
                            {{ $haki->tanggal_kadaluarsa ? $haki->tanggal_kadaluarsa->format('d F Y') : '-' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-label">Fakultas</div>
                        <div class="info-value text-secondary">{{ $haki->faculty->nama ?? '-' }}</div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-label">Program Studi / Jurusan</div>
                        <div class="info-value text-secondary">{{ $haki->studyProgram->nama ?? '-' }}</div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-label">Tahun</div>
                        <div class="info-value text-secondary">{{ $haki->tahun ?? '-' }}</div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-label">Status Masa Berlaku</div>
                        <div class="info-value">
                            @if($haki->status === 'aktif')
                                <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle px-3 py-2 rounded-pill">
                                    <i class="bi bi-check-circle me-1"></i> Aktif
                                </span>
                            @else
                                <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary-subtle px-3 py-2 rounded-pill">
                                    <i class="bi bi-x-circle me-1"></i> Nonaktif
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="info-label">Deskripsi</div>
                        <div class="p-3 bg-light rounded-3 text-secondary" style="white-space: pre-line;">
                            {{ $haki->deskripsi ?? 'Tidak ada deskripsi.' }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informasi File Sertifikat -->
            <div class="card card-custom p-4">
                <h5 class="fw-bold mb-3 text-primary">
                    <i class="bi bi-file-earmark-pdf-fill me-2"></i>
                    Informasi File Sertifikat
                </h5>

                @if($haki->file_sertifikat)
                    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 p-3 bg-light rounded-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="fs-2 text-danger">
                                <i class="bi bi-file-earmark-check-fill"></i>
                            </div>

                            <div>
                                <div class="info-label mb-1">Nama File</div>
                                <div class="fw-semibold text-dark text-break">
                                    {{ basename($haki->file_sertifikat) }}
                                </div>
                                <small class="text-secondary">
                                    File tersimpan secara privat.
                                </small>
                            </div>
                        </div>

                        <a href="{{ route('admin.haki.certificate', $haki) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="btn btn-primary rounded-pill px-4 flex-shrink-0">
                            <i class="bi bi-eye-fill me-1"></i>
                            Lihat Sertifikat
                        </a>
                    </div>

                    <div class="alert alert-info mt-3 mb-0 small">
                        <i class="bi bi-info-circle-fill me-1"></i>
                        Periksa kesesuaian sertifikat dengan judul, jenis, nomor sertifikat, dan tanggal terbit sebelum mengambil keputusan verifikasi.
                    </div>
                @else
                    <div class="alert alert-warning mb-0">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        Belum ada file sertifikat yang diunggah.
                    </div>
                @endif
            </div>
        </div>

        <!-- Informasi Pemilik -->
        <div class="col-lg-4">
            <div class="card card-custom p-4">
                <h5 class="fw-bold mb-4 text-primary pb-3 border-bottom">
                    <i class="bi bi-person-lines-fill me-2"></i>
                    Informasi Pemilik
                </h5>

                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 54px; height: 54px; font-size: 1.5rem;">
                        <i class="bi bi-person-fill"></i>
                    </div>

                    <div>
                        <div class="fw-bold fs-6 text-dark">{{ $haki->user->name ?? '-' }}</div>
                        <span class="badge bg-info text-dark fw-semibold">
                            {{ ucfirst($haki->user->user_type ?? 'User') }}
                        </span>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="info-label">NIM / NIP</div>
                    <div class="info-value text-secondary">
                        {{ $haki->user->identity_number ?? '-' }}
                    </div>
                </div>

                <div class="mb-3">
                    <div class="info-label">Email</div>
                    <div class="info-value text-secondary text-break">
                        {{ $haki->user->email ?? '-' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

</main>

<!-- Modal Penolakan -->
@if($haki->verification_status === 'menunggu')
<div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <form action="{{ route('admin.haki.reject', $haki) }}" method="POST">
                @csrf

                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-danger" id="rejectModalLabel">
                        <i class="bi bi-x-circle-fill me-2"></i>
                        Tolak Pengajuan HAKI
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <p class="text-secondary">
                        Berikan alasan penolakan agar pemilik mengetahui bagian yang perlu diperbaiki.
                    </p>

                    <label for="rejection_reason" class="form-label fw-semibold">
                        Alasan Penolakan <span class="text-danger">*</span>
                    </label>

                    <textarea
                        name="rejection_reason"
                        id="rejection_reason"
                        class="form-control"
                        rows="4"
                        maxlength="2000"
                        required
                        placeholder="Contoh: Nomor sertifikat pada formulir tidak sesuai dengan dokumen sertifikat."
                    >{{ old('rejection_reason') }}</textarea>

                    @error('rejection_reason')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror

                    <div class="form-text">Maksimal 2000 karakter.</div>
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="btn btn-danger rounded-pill px-4">
                        <i class="bi bi-x-circle me-1"></i>
                        Konfirmasi Penolakan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<!-- Footer -->
<footer class="bg-white border-top py-4 mt-auto">
    <div class="container text-center text-secondary small">
        <p class="mb-0">
            &copy; {{ date('Y') }} HAKIKU — Administrator Portal Pencatatan HAKI Kampus.
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
