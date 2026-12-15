<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - Azka Syahmi Ramadhan Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 245px;
            --sidebar-bg: #2a3042;
            --sidebar-text: #a6b0cf;
            --sidebar-active: #ffffff;
            --body-bg: #f8f8fb;
        }

        body {
            background-color: var(--body-bg);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            overflow-x: hidden;
        }

        .sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background-color: var(--sidebar-bg);
            color: var(--sidebar-text);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1040;
            transition: transform 0.25s ease;
        }

        .sidebar-brand {
            height: 64px;
            display: flex;
            align-items: center;
            padding: 0 1.25rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            color: #ffffff;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        }

        .sidebar-heading {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #6a7187;
            padding: 1rem 1.25rem 0.4rem;
            font-weight: 600;
        }

        .sidebar .nav-link {
            color: var(--sidebar-text);
            padding: 0.6rem 1.25rem;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: var(--sidebar-active);
            background-color: rgba(255, 255, 255, 0.05);
        }

        .sidebar .sub-menu .nav-link {
            padding-left: 2.5rem;
            font-size: 0.85rem;
        }

        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.25s ease;
        }

        .topbar {
            height: 64px;
            background-color: #ffffff;
            border-bottom: 1px solid #eff2f7;
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .avatar-circle {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background-color: #556ee6;
            color: #ffffff;
            font-weight: 600;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .content-area {
            padding: 1.5rem;
            flex: 1 0 auto;
        }

        .skote-card {
            background: #ffffff;
            border: 1px solid #eff2f7;
            border-radius: 0.35rem;
            box-shadow: 0 0.75rem 1.5rem rgba(18, 38, 63, 0.03);
        }

        .btn-skote-primary {
            background-color: #556ee6;
            border-color: #556ee6;
            color: #fff;
        }

        .btn-skote-primary:hover {
            background-color: #485ec4;
            border-color: #485ec4;
            color: #fff;
        }

        .app-footer {
            background-color: #f1f3f8;
            color: #74788d;
            font-size: 0.8rem;
            padding: 1rem 1.5rem;
            border-top: 1px solid #e6e9f0;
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

    <div class="main-wrapper">
        <header class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button type="button" class="btn btn-sm btn-light border" id="toggleSidebar" title="Toggle Menu">
                    ☰
                </button>
                <span class="text-muted small">Edit Produk</span>
            </div>

            <div class="d-flex align-items-center gap-3">
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center gap-2 text-decoration-none text-dark dropdown-toggle" data-bs-toggle="dropdown">
                        <span class="avatar-circle">
                            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                        </span>
                        <span class="small fw-medium">{{ auth()->user()->name ?? 'Admin' }}</span>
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

        <main class="content-area">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="text-uppercase fw-bold text-dark mb-0" style="letter-spacing: 0.04em;">Edit Produk</h6>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 small">
                        <li class="breadcrumb-item"><a href="{{ route('admin.produk.index') }}" class="text-decoration-none text-muted">Data Produk</a></li>
                        <li class="breadcrumb-item active text-muted" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger py-2 small">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="skote-card p-4">
                <h5 class="fw-semibold text-dark mb-4">Form Edit Produk ({{ $produk->id_produk }})</h5>

                <form action="{{ route('admin.produk.update', $produk->id_produk) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="id_produk" class="form-label">ID Produk</label>
                            <input type="text" id="id_produk" name="id_produk" value="{{ old('id_produk', $produk->id_produk) }}" class="form-control @error('id_produk') is-invalid @enderror" required>
                            @error('id_produk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="nama_produk" class="form-label">Nama Produk</label>
                            <input type="text" id="nama_produk" name="nama_produk" value="{{ old('nama_produk', $produk->nama_produk) }}" class="form-control @error('nama_produk') is-invalid @enderror" required>
                            @error('nama_produk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="kategori" class="form-label">Kategori</label>
                            <input type="text" id="kategori" name="kategori" value="{{ old('kategori', $produk->kategori) }}" class="form-control @error('kategori') is-invalid @enderror" required>
                            @error('kategori')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="harga" class="form-label">Harga (Rp)</label>
                            <input type="number" id="harga" name="harga" value="{{ old('harga', $produk->harga) }}" min="0" class="form-control @error('harga') is-invalid @enderror" required>
                            @error('harga')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="stok" class="form-label">Stok</label>
                            <input type="number" id="stok" name="stok" value="{{ old('stok', $produk->stok) }}" min="0" class="form-control @error('stok') is-invalid @enderror" required>
                            @error('stok')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-12">
                            <label for="gambar" class="form-label">Gambar Produk Baru (Opsional)</label>
                            <input type="file" id="gambar" name="gambar" accept="image/jpeg,image/png,image/jpg,image/webp" class="form-control @error('gambar') is-invalid @enderror">
                            <div class="form-text">Kosongkan jika tidak ingin mengganti gambar. Format: JPG, JPEG, PNG, WEBP. Maksimal 2MB.</div>
                            @error('gambar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            @if ($produk->gambar)
                                <div class="mt-2">
                                    <span class="d-block small text-muted mb-1">Gambar saat ini:</span>
                                    <img src="{{ asset($produk->gambar) }}" alt="{{ $produk->nama_produk }}" width="80" height="80" class="rounded object-fit-cover border">
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-skote-primary btn-sm px-4">Update</button>
                        <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary btn-sm px-3">Kembali</a>
                    </div>
                </form>
            </div>
        </main>

        <footer class="app-footer d-flex justify-content-between align-items-center">
            <span>{{ date('Y') }} © Azka Syahmi Ramadhan Store.</span>
            <span>Laravel Admin Dashboard</span>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('toggleSidebar')?.addEventListener('click', function () {
            if (window.innerWidth < 992) {
                document.getElementById('sidebar')?.classList.toggle('show');
            }
        });
    </script>
</body>
</html>