<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT Distribusi Maju Jaya - Distributor Tangan Pertama Jawa Timur</title>
    <meta name="description" content="PT Distribusi Maju Jaya adalah distributor tangan pertama untuk berbagai produk kebutuhan pokok dan barang konsumsi di wilayah Jawa Timur.">
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- FontAwesome -->
    <script src="https://kit.fontawesome.com/f714303560.js" crossorigin="anonymous"></script>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Custom CSS from existing project if available -->
    <link rel="stylesheet" href="{{ asset('/assets/css/style.css') }}">

    @vite([])
    
    <style>
        :root {
            --primary-color: #384a4e;
            --secondary-color: #BBD5DA;
            --bg-color: #F5F5F5;
            --accent-color: #FF0000;
            --text-dark: #2d3748;
            --text-light: #718096;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-dark);
            scroll-behavior: smooth;
        }

        h1, h2, h3, h4, h5, h6 {
            color: var(--primary-color);
            font-weight: 700;
        }

        /* Buttons */
        .btn-primary-custom {
            background-color: var(--primary-color);
            color: #ffffff;
            border: 2px solid var(--primary-color);
            transition: all 0.3s ease;
        }
        
        .btn-primary-custom:hover {
            background-color: transparent;
            color: var(--primary-color);
        }

        .btn-secondary-custom {
            background-color: var(--secondary-color);
            color: var(--primary-color);
            border: 2px solid var(--secondary-color);
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .btn-secondary-custom:hover {
            background-color: var(--primary-color);
            color: #ffffff;
            border-color: var(--primary-color);
        }

        .btn-outline-custom {
            background-color: transparent;
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
            transition: all 0.3s ease;
        }

        .btn-outline-custom:hover {
            background-color: var(--primary-color);
            color: #ffffff;
        }

        /* Sections */
        section {
            padding: 80px 0;
        }

        .bg-primary-custom {
            background-color: var(--primary-color);
            color: white;
        }
        
        .bg-primary-custom h1, .bg-primary-custom h2, .bg-primary-custom h3 {
            color: white;
        }

        .bg-secondary-custom {
            background-color: var(--secondary-color);
            color: var(--primary-color);
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #ffffff 0%, var(--bg-color) 100%);
            padding: 120px 0 80px;
            position: relative;
            overflow: hidden;
        }
        
        .hero-image {
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(56, 74, 78, 0.15);
        }

        /* Services & Features Cards */
        .card-custom {
            background: #ffffff;
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
        }

        .card-custom:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(56, 74, 78, 0.1);
        }

        .icon-box {
            width: 70px;
            height: 70px;
            background-color: var(--secondary-color);
            color: var(--primary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 20px;
        }

        /* Testimonials */
        .testimonial-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            border-left: 5px solid var(--secondary-color);
        }

        /* Owner Profile */
        .owner-img {
            width: 250px;
            height: 250px;
            object-fit: cover;
            border-radius: 50%;
            border: 8px solid var(--secondary-color);
        }

        /* Floating WA */
        .floating-wa {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 60px;
            height: 60px;
            background-color: #25D366;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            box-shadow: 0 4px 15px rgba(37, 211, 102, 0.4);
            z-index: 1000;
            transition: transform 0.3s ease;
        }

        .floating-wa:hover {
            transform: scale(1.1);
            color: white;
        }

        /* Map Embed */
        .map-container {
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top py-3" style="top: 0;position: fixed;width: 100%;">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="#" style="color: var(--primary-color);">
                <i class="fa-solid fa-truck-fast fs-3"></i>
                <span>Maju Jaya</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto fw-medium">
                    <li class="nav-item"><a class="nav-link px-3" href="#hero">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="#about">Tentang Kami</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="#services">Layanan</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="#usp">Keunggulan</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="#contact">Kontak</a></li>
                </ul>
                <div class="d-flex gap-2 mt-3 mt-lg-0">
                    <a class="btn btn-outline-custom rounded-pill px-4" href="/login">
                        @if(!session('user_id_role'))
                            Login
                        @else
                            Dashboard
                        @endif
                    </a>
                    @if(session('user_id_role'))
                        <a class="btn btn-outline-danger rounded-pill px-4" href="/logout">Logout</a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <div style="z-index: 0 !important; position: relative; margin-top: 50px">

    <!-- Hero Section -->
    <section class="hero-section" id="hero">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="badge bg-secondary-custom text-primary px-3 py-2 rounded-pill mb-3 fw-bold">Distributor Tangan Pertama</span>
                    <h1 class="display-4 fw-bolder mb-4" style="line-height: 1.2;">Distribusi Cepat, Tepat, dan Terpercaya</h1>
                    <p class="fs-5 mb-5" style="color: var(--text-light);">Memastikan ketersediaan barang di setiap ritel Anda dengan pengiriman tepat waktu dan jangkauan distribusi yang luas di seluruh Jawa Timur.</p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="#contact" class="btn btn-primary-custom btn-lg rounded-pill px-5 shadow-sm">Hubungi Kami</a>
                        <a href="#services" class="btn btn-outline-custom btn-lg rounded-pill px-5">Jadi Mitra</a>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <img src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Logistik Distribusi" class="img-fluid hero-image">
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="bg-white">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5 order-2 order-lg-1">
                    <img src="https://images.unsplash.com/photo-1519003722824-194d4455a60c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Warehouse Distribusi" class="img-fluid rounded-4 shadow-sm">
                </div>
                <div class="col-lg-7 order-1 order-lg-2">
                    <h2 class="mb-4">Tentang PT Distribusi Maju Jaya</h2>
                    <p class="fs-5 mb-4" style="color: var(--text-light);">Kami adalah distributor tangan pertama untuk berbagai produk kebutuhan pokok dan barang konsumsi (FMCG) di wilayah Jawa Timur. Fokus utama perusahaan adalah ketepatan waktu pengiriman dan jangkauan area distribusi yang luas guna memastikan ketersediaan barang di setiap ritel.</p>
                    
                    <div class="row g-4 mt-2">
                        <div class="col-md-6">
                            <div class="d-flex align-items-start gap-3">
                                <div class="text-primary fs-3"><i class="fa-solid fa-eye"></i></div>
                                <div>
                                    <h4 class="h5 fw-bold mb-2">Visi</h4>
                                    <p class="mb-0 text-muted">Menjadi distributor terdepan berbasis teknologi di Indonesia.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-start gap-3">
                                <div class="text-primary fs-3"><i class="fa-solid fa-bullseye"></i></div>
                                <div>
                                    <h4 class="h5 fw-bold mb-2">Misi</h4>
                                    <ul class="text-muted ps-3 mb-0">
                                        <li>Distribusi efisien & tepat waktu</li>
                                        <li>Perluas jangkauan ke pelosok</li>
                                        <li>Optimasi teknologi operasional</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services">
        <div class="container">
            <div class="text-center mb-5 pb-3">
                <span class="text-uppercase fw-bold text-primary tracking-wide">Layanan Kami</span>
                <h2 class="display-6 fw-bold mt-2">Solusi Distribusi Terbaik</h2>
            </div>
            
            <div class="row g-4 justify-content-center">
                <!-- Service 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card-custom p-4 p-lg-5">
                        <div class="icon-box">
                            <i class="fa-solid fa-boxes-stacked"></i>
                        </div>
                        <h4 class="mb-3">Distribusi Produk FMCG</h4>
                        <p class="text-muted mb-0">Penyaluran barang kebutuhan sehari-hari ke toko retail secara konsisten dan aman.</p>
                    </div>
                </div>
                <!-- Service 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card-custom p-4 p-lg-5">
                        <div class="icon-box">
                            <i class="fa-solid fa-calendar-check"></i>
                        </div>
                        <h4 class="mb-3">Pengiriman Terjadwal</h4>
                        <p class="text-muted mb-0">Sistem pengiriman rutin dan terjadwal untuk memastikan stok toko Anda selalu tersedia.</p>
                    </div>
                </div>
                <!-- Service 3 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card-custom p-4 p-lg-5">
                        <div class="icon-box">
                            <i class="fa-solid fa-map-location-dot"></i>
                        </div>
                        <h4 class="mb-3">Manajemen Area Sales</h4>
                        <p class="text-muted mb-0">Pengelolaan wilayah distribusi berbasis data untuk efisiensi rute dan pencapaian target.</p>
                    </div>
                </div>
                <!-- Service 4 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card-custom p-4 p-lg-5">
                        <div class="icon-box">
                            <i class="fa-solid fa-satellite-dish"></i>
                        </div>
                        <h4 class="mb-3">Monitoring & Tracking</h4>
                        <p class="text-muted mb-0">Pelacakan aktivitas distribusi dan kunjungan tim sales lapangan secara real-time.</p>
                    </div>
                </div>
                <!-- Service 5 -->
                <div class="col-lg-4 col-md-6">
                    <div class="card-custom p-4 p-lg-5">
                        <div class="icon-box">
                            <i class="fa-solid fa-chart-line"></i>
                        </div>
                        <h4 class="mb-3">Digital Reporting</h4>
                        <p class="text-muted mb-0">Laporan kunjungan, stok, dan performa sales berbasis sistem yang terintegrasi.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- USP & Area Section -->
    <section id="usp" class="bg-primary-custom">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <h2 class="display-6 fw-bold mb-4">Mengapa Memilih Kami?</h2>
                    <p class="fs-5 opacity-75 mb-4">Kami menghadirkan nilai tambah melalui sistem yang terstruktur dan tim profesional.</p>
                    
                    <ul class="list-unstyled mb-0 fs-5">
                        <li class="mb-3 d-flex align-items-center gap-3">
                            <i class="fa-solid fa-circle-check text-info"></i>
                            Jangkauan distribusi luas di seluruh Jawa Timur
                        </li>
                        <li class="mb-3 d-flex align-items-center gap-3">
                            <i class="fa-solid fa-circle-check text-info"></i>
                            Pengiriman sangat tepat waktu
                        </li>
                        <li class="mb-3 d-flex align-items-center gap-3">
                            <i class="fa-solid fa-circle-check text-info"></i>
                            Sistem monitoring armada berbasis GPS
                        </li>
                        <li class="mb-3 d-flex align-items-center gap-3">
                            <i class="fa-solid fa-circle-check text-info"></i>
                            Tim sales & lapangan berpengalaman
                        </li>
                        <li class="d-flex align-items-center gap-3">
                            <i class="fa-solid fa-circle-check text-info"></i>
                            Transparansi laporan stok & performa
                        </li>
                    </ul>
                </div>
                <div class="col-lg-6 text-center">
                    <div class="bg-white rounded-4 p-4 p-lg-5 shadow">
                        <h3 class="text-primary mb-4">Area Operasional</h3>
                        <!-- Placeholder map area Jatim -->
                        <div class="map-container mb-4" style="height: 250px; background-color: var(--secondary-color); display: flex; align-items: center; justify-content: center; z-index: 0;">
                            <i class="fa-solid fa-map-location text-primary" style="font-size: 80px; opacity: 0.5;"></i>
                        </div>
                        <h4 class="text-dark fw-bold mb-0">Coverage Area: <span style="color: var(--primary-color);">Jawa Timur</span></h4>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials & Owner -->
    <section id="testimonials" class="bg-white">
        <div class="container">
            <div class="row g-5">
                <!-- Testimonials -->
                <div class="col-lg-7">
                    <h2 class="mb-5">Apa Kata Mitra Kami?</h2>
                    <div class="d-flex flex-column gap-4">
                        <div class="testimonial-card">
                            <div class="d-flex gap-2 text-warning mb-3">
                                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                            </div>
                            <p class="fs-5 text-dark fst-italic mb-4">"Distribusi selalu tepat waktu dan sangat membantu operasional toko kami. Stok barang kebutuhan tidak pernah kosong berkat pengiriman rutin."</p>
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-secondary-custom rounded-circle d-flex align-items-center justify-content-center fw-bold text-primary" style="width: 50px; height: 50px;">MR</div>
                                <div>
                                    <h6 class="fw-bold mb-0">Mitra Retail</h6>
                                    <small class="text-muted">Toko Kelontong Surabaya</small>
                                </div>
                            </div>
                        </div>

                        <div class="testimonial-card">
                            <div class="d-flex gap-2 text-warning mb-3">
                                <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                            </div>
                            <p class="fs-5 text-dark fst-italic mb-4">"Sistem pelaporan yang transparan membuat kerja sama lebih mudah. Kami bisa memantau pergerakan barang dengan sangat akurat."</p>
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-secondary-custom rounded-circle d-flex align-items-center justify-content-center fw-bold text-primary" style="width: 50px; height: 50px;">PS</div>
                                <div>
                                    <h6 class="fw-bold mb-0">Partner Supplier</h6>
                                    <small class="text-muted">Pabrik FMCG Sidoarjo</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Owner Profile -->
                <div class="col-lg-5 text-center">
                    <div class="p-4 p-lg-5 bg-light rounded-4 shadow-sm h-100 d-flex flex-column align-items-center justify-content-center">
                        <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Profil Owner" class="owner-img mb-4">
                        <h4 class="fw-bold mb-2">Bapak Budi Santoso</h4>
                        <p class="text-primary fw-medium mb-4">Founder & CEO</p>
                        
                        <p class="text-muted mb-4">Berpengalaman lebih dari 15 tahun di industri logistik dan distribusi. Memiliki visi kuat untuk melakukan digitalisasi pada seluruh alur kerja lapangan guna meningkatkan efisiensi dan transparansi performa tim sales.</p>
                        
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            <span class="badge bg-white text-dark border px-3 py-2 rounded-pill">15+ Tahun Pengalaman</span>
                            <span class="badge bg-white text-dark border px-3 py-2 rounded-pill">Fokus Digitalisasi</span>
                            <span class="badge bg-white text-dark border px-3 py-2 rounded-pill">Pakar Logistik</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="bg-secondary-custom text-center py-5">
        <div class="container py-4">
            <h2 class="display-6 fw-bold mb-4">Siap Mengembangkan Bisnis Anda?</h2>
            <p class="fs-5 mb-5 mx-auto" style="max-width: 700px; color: var(--primary-color);">Bergabunglah sebagai mitra ritel atau supplier kami dan nikmati kemudahan distribusi barang secara profesional dan transparan.</p>
            <div class="d-flex gap-3 justify-content-center flex-wrap">
                <a href="#contact" class="btn btn-primary-custom btn-lg rounded-pill px-5 shadow">Hubungi Kami Sekarang</a>
                <a href="https://wa.me/6281234567890" target="_blank" class="btn bg-white text-primary btn-lg border-0 rounded-pill px-5 shadow fw-bold">Ajukan Kerja Sama</a>
            </div>
        </div>
    </section>

    <!-- Contact & Footer -->
    <section id="contact" class="pb-0 bg-white">
        <div class="container">
            <div class="row g-5 mb-5">
                <div class="col-lg-5">
                    <h2 class="mb-4">Hubungi Kami</h2>
                    <p class="text-muted mb-4">Punya pertanyaan seputar layanan kami? Tim kami siap membantu Anda.</p>
                    
                    <ul class="list-unstyled d-flex flex-column gap-3 mb-5">
                        <li class="d-flex align-items-start gap-3">
                            <div class="text-primary fs-4 mt-1"><i class="fa-solid fa-location-dot"></i></div>
                            <div>
                                <h6 class="fw-bold mb-1">Kantor Pusat</h6>
                                <p class="text-muted mb-0">Jl. Distribusi Raya No. 88, Rungkut Industri,<br>Surabaya, Jawa Timur 60293</p>
                            </div>
                        </li>
                        <li class="d-flex align-items-center gap-3">
                            <div class="text-primary fs-4"><i class="fa-solid fa-phone"></i></div>
                            <div>
                                <h6 class="fw-bold mb-1">Telepon</h6>
                                <p class="text-muted mb-0">(031) 1234 5678</p>
                            </div>
                        </li>
                        <li class="d-flex align-items-center gap-3">
                            <div class="text-primary fs-4"><i class="fa-brands fa-whatsapp"></i></div>
                            <div>
                                <h6 class="fw-bold mb-1">WhatsApp</h6>
                                <p class="text-muted mb-0">+62 812 3456 7890</p>
                            </div>
                        </li>
                        <li class="d-flex align-items-center gap-3">
                            <div class="text-primary fs-4"><i class="fa-solid fa-envelope"></i></div>
                            <div>
                                <h6 class="fw-bold mb-1">Email</h6>
                                <p class="text-muted mb-0">info@majuutama.co.id</p>
                            </div>
                        </li>
                    </ul>

                    <form>
                        <h5 class="fw-bold mb-3">Kirim Pesan Cepat</h5>
                        <div class="mb-3">
                            <input type="text" class="form-control rounded-3 py-2" placeholder="Nama Lengkap">
                        </div>
                        <div class="mb-3">
                            <input type="email" class="form-control rounded-3 py-2" placeholder="Alamat Email">
                        </div>
                        <div class="mb-3">
                            <textarea class="form-control rounded-3" rows="3" placeholder="Pesan Anda"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary-custom w-100 rounded-pill py-2">Kirim Pesan</button>
                    </form>
                </div>
                <div class="col-lg-7">
                    <div class="map-container h-100">
                        <!-- Dummy Google Maps Embed pointing to Surabaya -->
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126646.2097059733!2d112.64188734260388!3d-7.275612004667232!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fbf8381ac47f%3A0x3027a76e352be40!2sSurabaya%2C%20East%20Java!5e0!3m2!1sen!2sid!4v1699999999999!5m2!1sen!2sid" width="100%" height="100%" style="border:0; min-height: 500px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-primary-custom py-4 border-top" style="border-color: rgba(255,255,255,0.1) !important;">
            <div class="container text-center">
                <p class="mb-0 text-white-50">&copy; {{ date('Y') }} PT Distribusi Maju Jaya. Hak Cipta Dilindungi.</p>
            </div>
        </div>
    </section>

    </div>

    <!-- Floating WhatsApp -->
    <a href="https://wa.me/6281234567890" target="_blank" class="floating-wa text-decoration-none" title="Hubungi kami via WhatsApp" style="z-index: 64 !important">
        <i class="fa-brands fa-whatsapp"></i>
    </a>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
