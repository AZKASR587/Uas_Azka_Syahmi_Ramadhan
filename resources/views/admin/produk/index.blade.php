<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Produk - Azka Syahmi Ramadhan Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 245px;
            --sidebar-bg: #2a3042;
            --sidebar-text: #a6b0cf;
            --sidebar-active: #ffffff;
            --body-bg: #f4f6fa;
            --accent-primary: #556ee6;
            --accent-primary-hover: #445bd1;
            --border-soft: #e9ecf3;
        }

        body {
            background-color: var(--body-bg);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            overflow-x: hidden;
            color: #343a40;
        }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: linear-gradient(180deg, #2a3042 0%, #232838 100%);
            color: var(--sidebar-text);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1040;
            transition: transform 0.25s ease;
            box-shadow: 0 4px 18px rgba(18, 38, 63, 0.08);
        }

        .sidebar-brand {
            height: 64px;
            display: flex;
            align-items: center;
            padding: 0 1.25rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.03);
            border-bottom: 1px solid rgba(255, 255, 255, 0.07);
        }

        .sidebar-heading {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.09em;
            color: #7c85a2;
            padding: 1rem 1.25rem 0.4rem;
            font-weight: 700;
        }

        .sidebar .nav-link {
            color: var(--sidebar-text);
            padding: 0.62rem 1.25rem;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            border-left: 3px solid transparent;
            transition: all 0.18s ease;
        }

        .sidebar .nav-link:hover {
            color: var(--sidebar-active);
            background-color: rgba(85, 110, 230, 0.12);
        }

        .sidebar .nav-link.active {
            color: var(--sidebar-active);
            background-color: rgba(85, 110, 230, 0.2);
            border-left-color: #6c82f5;
            font-weight: 500;
        }

        .sidebar .sub-menu .nav-link {
            padding-left: 2.5rem;
            font-size: 0.85rem;
        }

        /* Main wrapper */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.25s ease;
        }

        /* Topbar */
        .topbar {
            height: 64px;
            background-color: #ffffff;
            border-bottom: 1px solid var(--border-soft);
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1020;
            box-shadow: 0 2px 10px rgba(18, 38, 63, 0.03);
        }

        .search-box {
            background-color: #f3f5fa;
            border: 1px solid transparent;
            border-radius: 30px;
            padding: 0.45rem 1rem;
            font-size: 0.85rem;
            width: 235px;
            transition: all 0.2s ease;
        }

        .search-box:focus {
            outline: none;
            border-color: rgba(85, 110, 230, 0.45);
            box-shadow: 0 0 0 3px rgba(85, 110, 230, 0.12);
            background-color: #ffffff;
        }

        .avatar-circle {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, #556ee6 0%, #34c38f 100%);
            color: #ffffff;
            font-weight: 600;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        /* Card & Table */
        .content-area {
            padding: 1.5rem;
            flex: 1 0 auto;
        }

        .skote-card {
            background: #ffffff;
            border: 1px solid var(--border-soft);
            border-radius: 0.5rem;
            box-shadow: 0 0.75rem 1.5rem rgba(18, 38, 63, 0.04);
        }

        .btn-skote-primary {
            background-color: var(--accent-primary);
            border-color: var(--accent-primary);
            color: #fff;
            font-weight: 500;
        }

        .btn-skote-primary:hover {
            background-color: var(--accent-primary-hover);
            border-color: var(--accent-primary-hover);
            color: #fff;
        }

        .btn-pdf-soft {
            background-color: #fff1f2;
            border: 1px solid #fecdd3;
            color: #be123c;
            font-weight: 500;
        }

        .btn-pdf-soft:hover {
            background-color: #e11d48;
            border-color: #e11d48;
            color: #fff;
        }

        .badge-kategori {
            background-color: #eef2ff;
            color: #4338ca;
            border: 1px solid #c7d2fe;
            font-weight: 500;
            padding: 0.35em 0.65em;
        }

        .badge-stok {
            background-color: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
            font-weight: 600;
        }

        .badge-stok.low {
            background-color: #fffbeb;
            color: #b45309;
            border-color: #fde68a;
        }

        .produk-thumb {
            width: 64px;
            height: 64px;
            object-fit: cover;
            border-radius: 0.4rem;
            border: 1px solid var(--border-soft);
            background-color: #f8f9fc;
        }

        .table thead th {
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: #495057;
            background-color: #f8f9fc;
            border-bottom: 2px solid var(--border-soft);
        }

        .table tbody tr:hover td {
            background-color: #f9faff;
        }

        .table tbody td {
            font-size: 0.875rem;
            color: #3f4652;
            vertical-align: middle;
        }

        .page-item.active .page-link {
            background-color: var(--accent-primary);
            border-color: var(--accent-primary);
        }

        /* Footer */
        .app-footer {
            background-color: #ffffff;
            color: #74788d;
            font-size: 0.8rem;
            padding: 1rem 1.5rem;
            border-top: 1px solid var(--border-soft);
        }

        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-wrapper {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <span>AZKA STORE</span>
        </div>

        <div class="sidebar-heading">Menu</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link active" data-bs-toggle="collapse" href="#menuAzkaStore" role="button" aria-expanded="true">
                    <span>★</span>
                    <span>Azka Store</span>
                </a>
                <div class="collapse show sub-menu" id="menuAzkaStore">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home') }}" target="_blank">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="{{ route('admin.produk.index') }}">Data Produk</a>
                        </li>
                    </ul>
                </div>
            </li>
        </ul>
    </aside>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Topbar -->
        <header class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button type="button" class="btn btn-sm btn-light border" id="toggleSidebar" title="Toggle Menu">
                    ☰
                </button>
                <input type="text" id="quickSearch" class="search-box" placeholder="Search produk...">
            </div>

            <div class="d-flex align-items-center gap-3">
                <button type="button" class="btn btn-sm btn-light border" id="btnFullscreen" title="Fullscreen">
                    ⛶
                </button>

                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center gap-2 text-decoration-none text-dark dropdown-toggle" data-bs-toggle="dropdown">
                        <span class="avatar-circle">
                            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                        </span>
                        <span class="small fw-semibold">{{ auth()->user()->name ?? 'Admin' }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li>
                            <a class="dropdown-item small" href="{{ route('home') }}" target="_blank">Lihat Website</a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item small text-danger">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="content-area">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="text-uppercase fw-bold text-dark mb-0" style="letter-spacing: 0.04em;">Dashboard</h6>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 small">
                        <li class="breadcrumb-item"><a href="{{ route('admin.produk.index') }}" class="text-decoration-none text-muted">Home</a></li>
                        <li class="breadcrumb-item active text-muted" aria-current="page">Data Produk</li>
                    </ol>
                </nav>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show py-2 small border-0 shadow-sm" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="skote-card p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <h5 class="fw-bold text-dark mb-0">Data Produk</h5>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.produk.pdf') }}" class="btn btn-pdf-soft btn-sm px-3">
                            Export PDF
                        </a>
                        <a href="{{ route('admin.produk.create') }}" class="btn btn-skote-primary btn-sm px-3">
                            + Add Data
                        </a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="tabelProduk" class="table table-bordered align-middle w-100">
                        <thead>
                            <tr>
                                <th width="50">No</th>
                                <th>ID Produk</th>
                                <th width="80">Gambar</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th width="145">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($produks as $index => $item)
                                @php
                                    $rawGambar = $item->gambar ? ltrim($item->gambar, '/') : null;
                                    $gambarSrc = null;

                                    if ($rawGambar) {
                                        if (str_starts_with($rawGambar, 'http://') || str_starts_with($rawGambar, 'https://')) {
                                            $gambarSrc = $rawGambar;
                                        } elseif (str_starts_with($rawGambar, 'storage/')) {
                                            $gambarSrc = asset($rawGambar);
                                        } elseif (file_exists(public_path($rawGambar))) {
                                            $gambarSrc = asset($rawGambar);
                                        } elseif (file_exists(public_path('images/' . $rawGambar))) {
                                            $gambarSrc = asset('images/' . $rawGambar);
                                        } else {
                                            $gambarSrc = asset('storage/' . $rawGambar);
                                        }
                                    }
                                @endphp
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><span class="fw-semibold text-dark">{{ $item->id_produk }}</span></td>
                                    <td class="text-center">
                                        @if($gambarSrc)
                                            <img
                                                src="{{ $gambarSrc }}"
                                                alt="{{ $item->nama_produk }}"
                                                class="produk-thumb"
                                                onerror="this.onerror=null; this.replaceWith(Object.assign(document.createElement('span'), {className:'text-muted small', textContent:'No Image'}));"
                                            >
                                        @else
                                            <span class="text-muted small">No Image</span>
                                        @endif
                                    </td>
                                    <td class="fw-medium text-dark">{{ $item->nama_produk }}</td>
                                    <td>
                                        <span class="badge rounded-pill badge-kategori">{{ $item->kategori }}</span>
                                    </td>
                                    <td class="fw-semibold text-primary">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="badge rounded-pill badge-stok {{ $item->stok <= 5 ? 'low' : '' }}">
                                            {{ $item->stok }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('admin.produk.edit', $item->id_produk) }}" class="btn btn-outline-success btn-sm px-2 py-1">Edit</a>
                                            <form action="{{ route('admin.produk.destroy', $item->id_produk) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm px-2 py-1">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="app-footer d-flex justify-content-between align-items-center">
            <span>{{ date('Y') }} © Azka Syahmi Ramadhan Store.</span>
            <span>Laravel Admin Dashboard</span>
        </footer>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function () {
            const table = $('#tabelProduk').DataTable({
                pageLength: 10,
                language: {
                    search: "Search:",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries",
                    paginate: {
                        previous: "Previous",
                        next: "Next"
                    }
                }
            });

            $('#quickSearch').on('keyup', function () {
                table.search(this.value).draw();
            });

            $('#toggleSidebar').on('click', function () {
                if (window.innerWidth < 992) {
                    $('#sidebar').toggleClass('show');
                } else {
                    const isCollapsed = $('#sidebar').css('transform') !== 'none' && $('#sidebar').css('transform').includes('matrix');
                    if (!isCollapsed) {
                        $('#sidebar').css('transform', 'translateX(-100%)');
                        $('.main-wrapper').css('margin-left', '0');
                    } else {
                        $('#sidebar').css('transform', 'translateX(0)');
                        $('.main-wrapper').css('margin-left', 'var(--sidebar-width)');
                    }
                }
            });

            $('#btnFullscreen').on('click', function () {
                if (!document.fullscreenElement) {
                    document.documentElement.requestFullscreen().catch(() => {});
                } else {
                    document.exitFullscreen().catch(() => {});
                }
            });
        });
    </script>
</body>
</html>