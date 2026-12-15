<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Azka Store - Azka Syahmi Ramadhan Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bg-soft: #f5f7ff;
            --accent-indigo: #556ee6;
            --accent-indigo-hover: #4359cf;
            --text-dark: #1e293b;
            --text-muted-slate: #64748b;
        }

        html {
            scroll-behavior: smooth;
        }

        #katalog,
        #tentang,
        #kontak {
            scroll-margin-top: 85px;
        }

        body {
            background-color: #ffffff;
            color: var(--text-dark);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            overflow-x: hidden;
        }

        /* Navbar */
        .store-navbar {
            position: sticky;
            top: 0;
            z-index: 1050;
            background: linear-gradient(90deg, #eef2ff 0%, #f5f3ff 100%);
            border-bottom: 1px solid #e2e8f0;
            padding: 0.85rem 0;
            box-shadow: 0 2px 12px rgba(30, 41, 59, 0.04);
        }

        .brand-mark {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: linear-gradient(135deg, #38bdf8 0%, #556ee6 100%);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.95rem;
        }

        .brand-sub {
            font-size: 0.72rem;
            color: var(--text-muted-slate);
            line-height: 1;
        }

        .nav-link-clean {
            position: relative;
            color: #475569;
            font-size: 0.9rem;
            font-weight: 500;
            text-decoration: none;
            padding: 0.25rem 0;
            transition: color 0.18s ease;
        }

        .nav-link-clean:hover,
        .nav-link-clean.active {
            color: var(--accent-indigo);
            font-weight: 600;
        }

        .nav-link-clean.active::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: -2px;
            height: 2px;
            border-radius: 999px;
            background-color: var(--accent-indigo);
        }

        /* Wave Banner */
        .wave-header {
            position: relative;
            z-index: 1;
            background: linear-gradient(90deg, #38bdf8 0%, #7dd3fc 45%, #a5b4fc 100%);
            height: 82px;
            overflow: hidden;
        }

        .wave-header::after {
            content: "";
            position: absolute;
            left: -5%;
            right: -5%;
            bottom: -36px;
            height: 68px;
            background-color: #ffffff;
            border-radius: 55% 45% 0 0 / 85% 85% 0 0;
            pointer-events: none;
        }

        /* About / Hero Section */
        .about-section {
            padding: 3rem 0 3.5rem;
            background: radial-gradient(circle at 80% 20%, rgba(165, 180, 252, 0.14), transparent 55%);
        }

        .hero-frame {
            width: 240px;
            height: 240px;
            border-radius: 50%;
            background: linear-gradient(145deg, #e0e7ff 0%, #f1f5f9 100%);
            padding: 10px;
            box-shadow: 0 20px 40px rgba(85, 110, 230, 0.12);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
        }

        .hero-inner {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background-color: #ffffff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 1rem;
        }

        .hero-role {
            color: #6366f1;
            font-weight: 600;
            font-size: 1.05rem;
        }

        .btn-detail-indigo {
            background-color: var(--accent-indigo);
            border-color: var(--accent-indigo);
            color: #ffffff;
            border-radius: 0.45rem;
            padding: 0.55rem 1.25rem;
            font-size: 0.9rem;
            font-weight: 500;
            box-shadow: 0 8px 18px rgba(85, 110, 230, 0.25);
        }

        .btn-detail-indigo:hover {
            background-color: var(--accent-indigo-hover);
            border-color: var(--accent-indigo-hover);
            color: #ffffff;
        }

        /* Catalog Section */
        .catalog-section {
            background-color: var(--bg-soft);
            padding: 3.5rem 0;
            border-top: 1px solid #eef2ff;
        }

        /* Contact Section (Terpisah dari Footer) */
        .contact-section {
            background-color: #ffffff;
            padding: 3.5rem 0;
            border-top: 1px solid #e2e8f0;
        }

        .contact-card {
            background-color: #f8faff;
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            padding: 1.5rem;
            height: 100%;
        }

        .product-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            height: 100%;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 28px rgba(30, 41, 59, 0.08);
        }

        .product-img {
            width: 100%;
            height: 205px;
            object-fit: cover;
            background-color: #f8fafc;
        }

        .badge-kat {
            background-color: #eef2ff;
            color: #4338ca;
            font-weight: 600;
            font-size: 0.75rem;
        }

        /* Footer */
        .store-footer {
            background-color: #1e293b;
            color: #cbd5e1;
            font-size: 0.85rem;
            padding: 1.25rem 0;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="store-navbar">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
            <a href="{{ route('home') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                <span class="brand-mark">A</span>
                <div>
                    <div class="fw-bold text-dark" style="font-size: 0.98rem; line-height: 1.15;">Azka Store</div>
                    <div class="brand-sub">tech & gear</div>
                </div>
            </a>

            <div class="d-flex align-items-center gap-4">
                <a href="#katalog" class="nav-link-clean">Katalog</a>
                <a href="#tentang" class="nav-link-clean active">Tentang</a>
                <a href="#kontak" class="nav-link-clean">Kontak</a>
                @auth
                    <a href="{{ route('admin.produk.index') }}" class="btn btn-sm btn-detail-indigo">Dashboard Admin</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Login Admin</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Soft Wave Header -->
    <div class="wave-header"></div>

    <!-- Bagian 1: Tentang -->
    <section class="about-section" id="tentang">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-md-5 text-center">
                    <div class="hero-frame">
                        <div class="hero-inner">
                            <span class="fw-bold text-dark fs-4">AZKA</span>
                            <span class="small text-muted">STORE</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-7 text-center text-md-start">
                    <span class="badge rounded-pill badge-kat mb-2">Tentang Kami</span>
                    <h1 class="display-5 fw-bold text-dark mb-1">Azka Store</h1>
                    <div class="hero-role mb-3">Kebutuhan Tech, Laptop & Aksesoris</div>
                    <p class="text-muted mb-4" style="max-width: 540px;">
                        Temukan pilihan produk terbaik untuk kuliah, produktivitas, gaming, dan kebutuhan harian di Azka Store.
                    </p>
                    <a href="#katalog" class="btn btn-detail-indigo">
                        Lihat Katalog →
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Bagian 2: Katalog Produk -->
    <section class="catalog-section" id="katalog">
        <div class="container">
            <div class="text-center mb-4">
                <h2 class="fw-bold text-dark mb-1">Katalog Produk Toko</h2>
                <p class="text-muted small mb-0">Temukan berbagai pilihan produk terbaik dan terbaru di Azka Store</p>
            </div>

            <div class="row g-4">
                @forelse($produks ?? [] as $item)
                    @php
                        $gambarRel = $item->gambar
                            ? (str_starts_with($item->gambar, 'images/') ? $item->gambar : 'images/' . $item->gambar)
                            : null;
                    @endphp
                    <div class="col-sm-6 col-lg-3">
                        <div class="product-card d-flex flex-column">
                            @if($gambarRel && file_exists(public_path($gambarRel)))
                                <img src="{{ asset($gambarRel) }}" alt="{{ $item->nama_produk }}" class="product-img">
                            @else
                                <div class="product-img d-flex align-items-center justify-content-center text-muted small">
                                    No Image
                                </div>
                            @endif

                            <div class="p-3 d-flex flex-column flex-grow-1">
                                <div class="mb-2">
                                    <span class="badge rounded-pill badge-kat">{{ $item->kategori }}</span>
                                </div>
                                <h5 class="fw-bold text-dark mb-1" style="font-size: 1.05rem;">{{ $item->nama_produk }}</h5>
                                <div class="text-muted small mb-2">Kode: {{ $item->id_produk }}</div>
                                @if(!empty($item->deskripsi))
                                    <p class="text-muted small mb-3 flex-grow-1">{{ $item->deskripsi }}</p>
                                @else
                                    <div class="flex-grow-1"></div>
                                @endif

                                <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                    <span class="fw-bold text-primary">Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                                    <span class="badge bg-secondary rounded-pill">Stok: {{ $item->stok }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center text-muted py-4">
                        Belum ada produk yang tersedia.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Bagian 3: Kontak (Terpisah dari Footer) -->
    <section class="contact-section" id="kontak">
        <div class="container">
            <div class="text-center mb-4">
                <span class="badge rounded-pill badge-kat mb-2">Hubungi Kami</span>
                <h2 class="fw-bold text-dark mb-1">Kontak Azka Store</h2>
                <p class="text-muted small mb-0">Informasi layanan dan lokasi Azka Store</p>
            </div>

            <div class="row g-4 justify-content-center">
                <div class="col-md-4">
                    <div class="contact-card">
                        <div class="fw-bold text-dark mb-1">Email</div>
                        <div class="text-muted small">azkasr836@gmail.com</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="contact-card">
                        <div class="fw-bold text-dark mb-1">Lokasi</div>
                        <div class="text-muted small">Tangerang Selatan</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="contact-card">
                        <div class="fw-bold text-dark mb-1">Pengelola</div>
                        <div class="text-muted small">Azka Syahmi Ramadhan Store</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="store-footer">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>© {{ date('Y') }} Azka Store (251011700012) - UAS Rekayasa Web</span>
            <span>Azka Syahmi Ramadhan Store</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const navLinks = document.querySelectorAll('.nav-link-clean[href^="#"]');
            const sections = Array.from(navLinks)
                .map(link => document.querySelector(link.getAttribute('href')))
                .filter(Boolean);

            function setActiveLink(id) {
                navLinks.forEach(link => {
                    link.classList.toggle('active', link.getAttribute('href') === '#' + id);
                });
            }

            navLinks.forEach(link => {
                link.addEventListener('click', function () {
                    const targetId = this.getAttribute('href').slice(1);
                    setActiveLink(targetId);
                });
            });

            window.addEventListener('scroll', function () {
                const scrollPos = window.scrollY + 140;
                let currentId = 'tentang';

                sections.forEach(sec => {
                    if (sec.offsetTop <= scrollPos) {
                        currentId = sec.id;
                    }
                });

                if ((window.innerHeight + window.scrollY) >= (document.body.scrollHeight - 40)) {
                    currentId = 'kontak';
                }

                setActiveLink(currentId);
            }, { passive: true });
        });
    </script>
</body>
</html>