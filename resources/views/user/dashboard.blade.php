<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Laporan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #264b6d;
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
        }

        /* HEADER FIXED */
        .info-box {
            position: fixed;
            top: 15px;
            right: 170px;
            background: white;
            padding: 6px 18px;
            border-radius: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
            font-size: 14px;
            font-weight: 600;
            z-index: 9999;
        }

        .logout-box {
            position: fixed;
            top: 15px;
            right: 25px;
            z-index: 9999;
        }

        .logout-box button {
            background: #ff0101;
            border: none;
            color: #ffffff;
            padding: 6px 16px;
            border-radius: 30px;
            font-weight: 600;
        }

        /* CONTAINER */
        .container-main {
            max-width: 1200px;
            margin: 110px auto 40px;
        }

        /* CARD */
        .card {
            border-radius: 18px;
            border: none;
            background: white;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.25);
        }

        /* TABLE */
        .table thead {
            background: #1e3c72;
            color: white;
        }

        .table tbody tr:hover {
            background: #f1f7ff;
            cursor: pointer;
        }

        .expand-row {
            display: none;
            background: #f9fbff;
        }

        /* BUTTON */
        .btn-theme {
            background: #ffc412;
            border: none;
            color: #1e3c72;
            padding: 8px 22px;
            border-radius: 30px;
            font-weight: 700;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.25);
        }

        .btn-theme:hover {
            opacity: 0.9;
        }

        /* IMAGE */
        .img-thumb {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.2s;
        }

        .img-thumb:hover {
            transform: scale(1.1);
        }

        /* MODAL */
        .modal-header {
            background: #1e3c72;
            color: white;
        }

        .modal-content {
            border-radius: 18px;
            overflow: hidden;
        }

        #modalImage {
            max-width: 100%;
            border-radius: 14px;
        }
    </style>
</head>

<body>

    <div class="info-box">
        <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
    </div>

    <div class="logout-box">
        <form action="{{ route('logout') }}" method="GET">
            @csrf
            <button type="submit">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </div>

    <div class="container-main container">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-white">
                <i class="bi bi-clipboard-data"></i> Laporan Saya
            </h3>

            <button type="button"
                class="btn-theme"
                data-bs-toggle="modal"
                data-bs-target="#reportModal">
                <i class="bi bi-plus-circle"></i> Buat Laporan
            </button>
        </div>

        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        <div class="card">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Tiket</th>
                                <th>Keluhan</th>
                                <th>Kategori</th>
                                <th>Dept</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Lampiran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>

                            @forelse($reports as $report)

                            <tr onclick="toggleDetail(this)">
                                <td class="fw-semibold text-primary">{{ $report->ticket }}</td>

                                <td>
                                    <div class="fw-semibold">{{ $report->title }}</div>
                                    <small class="text-muted">
                                        {{ \Illuminate\Support\Str::limit($report->description, 50) }}
                                    </small>
                                </td>

                                <td>
                                    @php
                                    $badgeColor = match($report->category) {
                                    'Critical'=>'danger',
                                    'Major'=>'warning',
                                    'Minor'=>'success',
                                    'Request'=>'info',
                                    default=>'secondary'
                                    };
                                    @endphp
                                    <span class="badge bg-{{ $badgeColor }}">
                                        {{ $report->category ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge bg-dark">
                                        {{ $report->department->name }}
                                    </span>
                                </td>

                                <td>
                                    @if($report->status=='pending')
                                    <span class="badge bg-warning text-dark">Open</span>
                                    @elseif($report->status=='process')
                                    <span class="badge bg-info">Process</span>
                                    @elseif($report->status=='done')
                                    <span class="badge bg-success">Closed</span>
                                    @else
                                    <span class="badge bg-danger">Cancel</span>
                                    @endif
                                </td>

                                <td>
                                    <small class="text-muted">
                                        {{ $report->created_at->format('d M Y') }}
                                    </small>
                                </td>

                                <td onclick="event.stopPropagation();">
                                    @if($report->attachment)
                                    <img src="{{ asset('storage/'.$report->attachment) }}"
                                        class="img-thumbnail img-thumb"
                                        onclick="viewImage(this.src)">
                                    @else
                                    -
                                    @endif
                                </td>

                                <td onclick="event.stopPropagation();">

                                    @if($report->status=='pending')

                                    <form action="{{ route('report.destroy',$report->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger rounded-pill">
                                            <i class="bi bi-x-circle"></i> Batalkan
                                        </button>
                                    </form>

                                    @elseif($report->status=='process')

                                    <span class="badge bg-info text-dark px-3 py-2 rounded-pill">
                                        <i class="bi bi-hourglass-split"></i> Diproses
                                    </span>

                                    @elseif($report->status=='done')

                                    <span class="badge bg-success px-3 py-2 rounded-pill">
                                        <i class="bi bi-check-circle-fill"></i> Selesai
                                    </span>

                                    @else

                                    <span class="badge bg-danger px-3 py-2 rounded-pill">
                                        <i class="bi bi-x-octagon-fill"></i> Dibatalkan
                                    </span>

                                    @endif

                                </td>
                            </tr>

                            <tr class="expand-row">
                                <td colspan="8">
                                    <strong>Deskripsi Lengkap:</strong>
                                    <p>{{ $report->description }}</p>
                                    @if($report->attachment)
                                    <img src="{{ asset('storage/'.$report->attachment) }}"
                                        width="120"
                                        class="img-thumbnail"
                                        onclick="viewImage(this.src)"
                                        style="cursor:pointer;">
                                    @endif
                                </td>
                            </tr>

                            @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted">
                                    Belum ada laporan
                                </td>
                            </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $reports->links() }}
                </div>

            </div>
        </div>
    </div>

    <!-- IMAGE MODAL -->
    <div class="modal fade" id="imageModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Preview Lampiran</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="modalImage" src="" class="img-fluid">
                </div>
            </div>
        </div>
    </div>

    <!-- REPORT MODAL -->
    <div class="modal fade" id="reportModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-plus-circle"></i> Buat Laporan Baru
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <form action="{{ route('report.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="modal-body">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Keluhan</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kategori</label>
                            <select name="category" class="form-select" required>
                                <option value="">-- Pilih --</option>
                                <option value="Critical">Critical</option>
                                <option value="Major">Major</option>
                                <option value="Minor">Minor</option>
                                <option value="Request">Request</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Department</label>
                            <select name="department_id" class="form-select" required>
                                @foreach($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Deskripsi</label>
                            <textarea name="description" rows="4" class="form-control" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Lampiran</label>
                            <input type="file" name="attachment" class="form-control">
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Batal
                        </button>
                        <button type="submit" class="btn-theme">
                            Kirim Laporan
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function toggleDetail(row) {
            const detail = row.nextElementSibling;
            if (detail && detail.classList.contains('expand-row')) {
                detail.style.display =
                    detail.style.display === 'table-row' ? 'none' : 'table-row';
            }
        }

        function viewImage(src) {
            const modal = new bootstrap.Modal(document.getElementById('imageModal'));
            document.getElementById('modalImage').src = src;
            modal.show();
        }
    </script>

</body>

</html>