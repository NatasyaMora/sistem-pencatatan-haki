<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar HAKI Publik - HAKIKU</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #102e67;
            --blue: #1765dc;
            --light-blue: #eaf2ff;
            --text: #142f65;
            --muted: #64748b;
            --border: #dce8fc;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text);
            background: linear-gradient(135deg, #f4f8ff, #ffffff 55%, #eef4ff);
            min-height: 100vh;
        }

        .navbar-custom {
            background: rgba(255, 255, 255, 0.96);
            border-bottom: 1px solid #e5edfa;
            padding: 16px 0;
        }

        .brand-name {
            color: var(--navy);
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .brand-subtitle {
            color: var(--muted);
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .btn-login {
            background: var(--blue);
            color: white;
            border-radius: 10px;
            padding: 9px 20px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: 0.2s;
        }

        .btn-login:hover {
            background: var(--navy);
            color: white;
        }

        .page-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 45px 20px 60px;
        }

        .page-heading {
            margin-bottom: 28px;
        }

        .page-heading h1 {
            color: var(--navy);
            font-size: clamp(24px, 4vw, 32px);
            font-weight: 800;
            letter-spacing: -1px;
            margin-bottom: 8px;
        }

        .page-heading p {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 0;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--blue);
            background: white;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 10px 16px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: 0.2s;
            margin-bottom: 22px;
        }

        .btn-back:hover {
            background: var(--light-blue);
            color: var(--navy);
        }

        .filter-card,
        .table-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(16, 46, 103, 0.045);
        }

        .filter-card {
            padding: 22px;
            margin-bottom: 22px;
        }

        .filter-title {
            color: var(--navy);
            font-size: 15px;
            font-weight: 800;
            margin-bottom: 18px;
        }

        .form-label {
            color: var(--text);
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            border: 1px solid var(--border);
            border-radius: 9px;
            min-height: 43px;
            font-family: inherit;
            font-size: 12px;
            color: var(--text);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(23, 101, 220, 0.10);
        }

        .btn-search {
            background: var(--blue);
            color: white;
            border: none;
            border-radius: 9px;
            min-height: 43px;
            width: 100%;
            font-size: 12px;
            font-weight: 700;
        }

        .btn-search:hover {
            background: var(--navy);
            color: white;
        }

        .btn-reset {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #f1f5f9;
            color: #475569;
            border-radius: 9px;
            min-height: 43px;
            width: 100%;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }

        .btn-reset:hover {
            background: #e2e8f0;
            color: var(--navy);
        }

        .table-card {
            overflow: hidden;
        }

        .table-header {
            padding: 20px 22px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .table-header h5 {
            color: var(--navy);
            font-size: 15px;
            font-weight: 800;
            margin: 0;
        }

        .data-count {
            color: var(--muted);
            font-size: 11px;
            font-weight: 600;
        }

        .table-responsive {
            width: 100%;
        }

        .table {
            margin-bottom: 0;
            min-width: 850px;
        }

        .table thead th {
            background: #f5f8ff;
            color: var(--navy);
            font-size: 11px;
            font-weight: 800;
            padding: 15px 16px;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        .table tbody td {
            color: #475569;
            font-size: 12px;
            padding: 16px;
            border-bottom: 1px solid #edf2fa;
            vertical-align: middle;
        }

        .table tbody tr:last-child td {
            border-bottom: none;
        }

        .table tbody tr:hover {
            background: #f8faff;
        }

        .owner-name {
            color: var(--navy);
            font-weight: 700;
        }

        .haki-title {
            color: #334155;
            font-weight: 600;
        }

        .type-badge {
            display: inline-block;
            background: var(--light-blue);
            color: var(--blue);
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .empty-state {
            padding: 55px 20px;
            text-align: center;
        }

        .empty-icon {
            width: 60px;
            height: 60px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: var(--light-blue);
            color: var(--blue);
            border-radius: 18px;
            font-size: 25px;
            margin: 0 auto 16px;
        }

        .empty-state h6 {
            color: var(--navy);
            font-weight: 800;
            margin-bottom: 7px;
        }

        .empty-state p {
            color: var(--muted);
            font-size: 12px;
            margin: 0;
        }

        .pagination {
            margin: 0;
        }

        .pagination .page-link {
            color: var(--blue);
            border-color: var(--border);
            font-size: 12px;
            font-weight: 600;
        }

        .pagination .active .page-link {
            background: var(--blue);
            border-color: var(--blue);
            color: white;
        }

        .pagination .disabled .page-link {
            color: #94a3b8;
        }

        .pagination-container {
            padding: 18px 22px;
            border-top: 1px solid var(--border);
        }

        .footer {
            text-align: center;
            color: var(--muted);
            font-size: 11px;
            padding: 25px 15px;
        }

        @media (max-width: 768px) {
            .page-container {
                padding: 30px 14px 45px;
            }

            .filter-card {
                padding: 17px;
            }

            .table-header {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar-custom">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="{{ route('public.dashboard') }}" class="text-decoration-none">
                <div class="brand-name">HAKIKU</div>
                <div class="brand-subtitle">SISTEM INFORMASI PENCATATAN HAKI</div>
            </a>

            <a href="{{ route('login') }}" class="btn-login">
                <i class="bi bi-box-arrow-in-right me-1"></i>
                Login
            </a>
        </div>
    </nav>

    <main class="page-container">

        <!-- Tombol Kembali -->
        <a href="{{ route('public.dashboard') }}" class="btn-back">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Dashboard
        </a>

        <!-- Judul Halaman -->
        <div class="page-heading">
            <h1>Daftar HAKI Publik</h1>
            <p>
                Jelajahi data Hak Kekayaan Intelektual yang telah dipublikasikan
                di lingkungan UIN Siber Syekh Nurjati Cirebon.
            </p>
        </div>

        <!-- Filter dan Pencarian -->
        <div class="filter-card">

            <div class="filter-title">
                <i class="bi bi-funnel me-2"></i>
                Pencarian dan Filter Data
            </div>

            <form action="{{ route('public.haki.index') }}" method="GET">

                @if (!empty($focus))
                    <input type="hidden" name="focus" value="{{ $focus }}">
                @endif

                <div class="row g-3">

                    <!-- Pencarian selalu ditampilkan -->
                    <div class="{{ !empty($focus) ? 'col-lg-4 col-md-6' : 'col-lg-6 col-md-6' }}">
                        <label for="search" class="form-label">
                            Cari HAKI
                        </label>

                        <input
                            type="text"
                            name="search"
                            id="search"
                            class="form-control"
                            placeholder="Judul atau nama pemilik..."
                            value="{{ $search }}"
                        >
                    </div>

                    <!-- Filter Jenis HAKI -->
                    @if ($focus === 'jenis_haki_id')
                        <div class="col-lg-4 col-md-6">
                            <label for="jenis_haki_id" class="form-label">
                                Jenis HAKI
                            </label>

                            <select name="jenis_haki_id" id="jenis_haki_id" class="form-select">
                                <option value="">Semua Jenis HAKI</option>

                                @foreach ($jenisOptions as $jenis)
                                    <option
                                        value="{{ $jenis->id }}"
                                        @selected($jenisHakiId == $jenis->id)
                                    >
                                        {{ $jenis->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <!-- Filter Fakultas -->
                    @if ($focus === 'faculty_id')
                        <div class="col-lg-4 col-md-6">
                            <label for="faculty_id" class="form-label">
                                Fakultas
                            </label>

                            <select name="faculty_id" id="faculty_id" class="form-select">
                                <option value="">Semua Fakultas</option>

                                @foreach ($faculties as $faculty)
                                    <option
                                        value="{{ $faculty->id }}"
                                        @selected($facultyId == $faculty->id)
                                    >
                                        {{ $faculty->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <!-- Filter Program Studi -->
                    @if ($focus === 'study_program_id')
                        <div class="col-lg-4 col-md-6">
                            <label for="study_program_id" class="form-label">
                                Program Studi
                            </label>

                            <select name="study_program_id" id="study_program_id" class="form-select">
                                <option value="">Semua Program Studi</option>

                                @foreach ($studyPrograms as $program)
                                    <option
                                        value="{{ $program->id }}"
                                        @selected($studyProgramId == $program->id)
                                    >
                                        {{ $program->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <!-- Tombol Cari -->
                    <div class="{{ !empty($focus) ? 'col-lg-2 col-md-6' : 'col-lg-3 col-md-6' }}">
                        <label class="form-label d-block">
                            &nbsp;
                        </label>

                        <button type="submit" class="btn-search">
                            <i class="bi bi-search me-1"></i>
                            Cari Data
                        </button>
                    </div>

                    <!-- Tombol Reset -->
                    <div class="{{ !empty($focus) ? 'col-lg-2 col-md-6' : 'col-lg-3 col-md-6' }}">
                        <label class="form-label d-block">
                            &nbsp;
                        </label>

                        <a href="{{ route('public.haki.index') }}" class="btn-reset">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            Reset Filter
                        </a>
                    </div>

                </div>
            </form>
        </div>

        <!-- Tabel Data HAKI -->
        <div class="table-card">

            <div class="table-header">
                <h5>
                    <i class="bi bi-journal-text me-2"></i>
                    Data HAKI yang Dipublikasikan
                </h5>

                <div class="data-count">
                    Total {{ $hakis->total() }} data ditemukan
                </div>
            </div>

            @if ($hakis->count() > 0)

                <div class="table-responsive">

                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nama Pemilik</th>
                                <th>Judul HAKI</th>
                                <th>Jenis HAKI</th>
                                <th>Tanggal Terbit</th>
                                <th>Fakultas</th>
                                <th>Program Studi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($hakis as $haki)
                                <tr>
                                    <td>
                                        <span class="owner-name">
                                            {{ $haki->user?->name ?? '-' }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="haki-title">
                                            {{ $haki->judul_haki }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="type-badge">
                                            {{ $haki->jenisHaki?->nama ?? '-' }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $haki->tanggal_terbit
                                            ? $haki->tanggal_terbit->locale('id')->translatedFormat('d F Y')
                                            : '-' }}
                                    </td>

                                    <td>
                                        {{ $haki->faculty?->nama ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $haki->studyProgram?->nama ?? '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>

                <!-- Pagination -->
                @if ($hakis->hasPages())
                    <div class="pagination-container">
                        {{ $hakis->links() }}
                    </div>
                @endif

            @else

                <!-- Kondisi Data Kosong -->
                <div class="empty-state">

                    <div class="empty-icon">
                        <i class="bi bi-search"></i>
                    </div>

                    <h6>Data HAKI Tidak Ditemukan</h6>

                    <p>
                        Belum ada data HAKI yang sesuai dengan pencarian atau filter yang dipilih.
                    </p>

                </div>

            @endif

        </div>

    </main>

    <!-- Footer -->
    <footer class="footer">
        © {{ date('Y') }} HAKIKU - UIN Siber Syekh Nurjati Cirebon
    </footer>

</body>
</html>
