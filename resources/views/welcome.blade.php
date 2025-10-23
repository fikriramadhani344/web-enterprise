<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>klug - Kuliah Luar Negeri Global</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* Color Palette: Dark Blue/Purple Gradient */
        :root {
    --primary-color: #3f51b5; /* Blue */
    --secondary-color: #9c27b0; /* Purple */
    --accent-blue: #007bff; /* Light Blue/Azure for button */
    --nav-bg: rgba(30, 48, 80, 0.95); /* Semi-transparent dark blue for a deep, modern look */
    --bg-light: #f8f9fa; /* Background for Layanan Kami */
}

body {
    font-family: 'Poppins', sans-serif;
    scroll-behavior: smooth;
    background-color: var(--bg-light);
}

/* ===== NAVBAR ===== */
/* Font dan dasar */
body {
  margin: 0;
  font-family: 'Poppins', sans-serif;
}

/* Navbar */
.navbar {
  width: 100%;
  height: 70px;
  background: linear-gradient(90deg, #4b006e, #3b6ee8);
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 60px;
  box-sizing: border-box;
}

/* Logo */
.logo {
  font-size: 32px;
  font-weight: 700;
  color: white;
  letter-spacing: 1px;
}

/* Menu utama */
.menu {
  display: flex;
  list-style: none;
  gap: 50px;
  margin: 0;
  padding: 0;
}

.menu li a {
  text-decoration: none;
  color: white;
  font-weight: 500;
  position: relative;
}

.menu li a::after {
  content: "";
  position: absolute;
  width: 0%;
  height: 2px;
  background: white;
  left: 0;
  bottom: -5px;
  transition: 0.3s;
}

.menu li a:hover::after,
.menu li a.active::after {
  width: 100%;
}

/* Bagian kanan (search + tombol) */
.right-section {
  display: flex;
  align-items: center;
  gap: 20px;
}

/* Kotak pencarian */
.search-box {
  display: flex;
  align-items: center;
  gap: 8px;
  color: rgba(255, 255, 255, 0.7);
  border-bottom: 1px solid rgba(255, 255, 255, 0.6);
  padding-bottom: 4px;
}

.search-box i {
  font-size: 16px;
}

.search-box input {
  background: transparent;
  border: none;
  outline: none;
  color: white;
  font-size: 14px;
  width: 150px;
}

.search-box input::placeholder {
  color: rgba(255, 255, 255, 0.6);
}

/* Tombol daftar online */
.btn-online {
  background: #0e63ce;
  color: white;
  border: none;
  border-radius: 30px;
  padding: 10px 25px;
  font-weight: 600;
  cursor: pointer;
  transition: 0.3s;
}

.btn-online:hover {
  background: #084da4;
}




/* -------------------- Home/Hero Section Styling -------------------- */
#home {
    min-height: 100vh;
    padding-top: 56px; 
    position: relative;
    
    /* --- KODE UNTUK GAMBAR HOME --- */
    background: 
        linear-gradient(rgba(0,0,0,0.1), rgba(0,0,0,0.1)), 
        url("../image/picgedung.png") center top/cover no-repeat;
    
    color: #fff;
    align-items: flex-end; 
}

/* Hero text box style */
.hero-box-klug {
    background: linear-gradient(90deg, #536dfe 0%, #7c4dff 100%); 
    padding: 20px 40px 20px 20px;
    width: 500px; 
    color: white;
    position: absolute;
    bottom: 50px; 
    left: 0; 
    border-radius: 0 10px 10px 0; 
    box-shadow: 0 5px 15px rgba(0,0,0,0.4);
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.hero-box-klug h1 {
    font-size: 1.3rem; 
    font-weight: 600;
    line-height: 1.4;
    margin: 0;
    width: 60%; 
}
.hero-box-klug .btn-selengkapnya {
    background-color: transparent; 
    color: white;
    border: 1px solid white;
    padding: 8px 15px;
    border-radius: 5px; 
    font-weight: 500;
    text-transform: uppercase;
    transition: all 0.3s;
}
.hero-box-klug .btn-selengkapnya:hover {
    background-color: rgba(255, 255, 255, 0.2);
}

/* Prototype UI Controls (Menu, Handoff, Test) */
.prototype-controls {
    position: absolute; 
    bottom: 10px; 
    left: 10px; 
    display: flex;
}
.prototype-controls .test-btn {
    position: absolute;
    right: 15px; 
}
.prototype-controls .btn {
    font-size: 0.75rem;
    padding: 5px 10px;
    border-radius: 5px;
    background-color: white;
    color: #333;
    border: 1px solid #ccc;
    font-weight: 500;
}

/* -------------------- General Section Styling -------------------- */

.section-title {
    font-family: 'Poppins', sans-serif;
    font-weight: 700;
    color: #333;
    margin-bottom: 50px; 
    font-size: 2.5rem; 
    text-align: center;
}

/* Tentang Kami */
#tentang {
    padding: 80px 0;
    background-color: white; 
}
#tentang p {
    max-width: 800px;
    margin: 0 auto;
    font-size: 1.1rem; 
    color: #555;
    line-height: 1.8; /* Kembali ke line-height standar untuk keterbacaan */
    text-align: center;
}

/* Layanan Kami Cards */
#layanan {
    padding: 80px 0;
    background-color: var(--bg-light); 
}
.service-card {
    position: relative;
    background-color: #fff;
    border-radius: 10px;
    overflow: hidden; 
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
    margin-bottom: 25px; 
    height: 200px; /* DIUBAH: Mengurangi tinggi kartu layanan dari 250px menjadi 200px */
    display: flex;
    align-items: flex-end; 
}
.service-card:hover {
    transform: translateY(-5px);
}
.service-card-bg {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-size: cover;
    background-position: center;
    z-index: 1; 
}
.service-card-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(to top, rgba(94, 53, 177, 0.8) 0%, rgba(94, 53, 177, 0.4) 50%, rgba(94, 53, 177, 0.2) 100%);
    z-index: 2; 
}
.service-card-content {
    position: relative;
    z-index: 3; 
    padding: 15px; /* DIUBAH: Mengurangi padding */
    color: white;
    font-weight: 600;
    font-size: 1.15rem; /* DIUBAH: Mengurangi ukuran font teks di kartu layanan */
}

/* Mitra Kami */
#mitra {
    padding-bottom: 80px; 
    padding-top: 80px;
    background-color: white;
    text-align: center;
}
.mitra-logo-box {
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 15px; /* DIUBAH: Mengurangi padding */
    display: flex;
    align-items: center;
    justify-content: center;
    height: 90px; /* DIUBAH: Mengurangi tinggi kotak logo mitra dari 120px menjadi 90px */
    margin-bottom: 20px;
    transition: box-shadow 0.3s;
}
.mitra-logo-box:hover {
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}
.mitra-logo-box img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}

/* Banner Konsultasi Gratis (Dibawah Mitra) */
.consult-banner {
    max-width: 1200px;
    margin: 0 auto;
    background: linear-gradient(90deg, #5e35b1 0%, #42a5f5 100%); 
    color: white;
    padding: 30px 40px;
    border-radius: 10px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.consult-text h3 {
    font-weight: 700;
    font-size: 1.5rem;
    margin: 0 0 5px 0;
}
.consult-text p {
    margin: 0;
    opacity: 0.9;
}
.btn-konsultasi {
    background: none;
    color: white;
    border: 1px solid white;
    padding: 10px 25px;
    border-radius: 5px;
    text-decoration: none;
    font-weight: 600;
    transition: background-color 0.3s;
}
.btn-konsultasi:hover {
    background-color: rgba(255, 255, 255, 0.1);
    color: white;
}

/* Artikel Terbaru */
#artikel {
    padding: 80px 0;
    background-color: var(--bg-light); 
    text-align: center;
}
.artikel-card {
    background-color: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    transition: box-shadow 0.3s;
    height: 100%; 
    margin-bottom: 30px;
}
.artikel-card:hover {
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}
.artikel-img-container {
    width: 100%;
    padding-top: 55%; /* DIUBAH: Mengurangi rasio tinggi gambar artikel dari 60% menjadi 55% */
    position: relative;
}
.artikel-img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.artikel-content {
    padding: 15px;
}
.artikel-content h5 {
    font-size: 1.05rem; /* DIUBAH: Mengurangi ukuran font judul artikel dari 1.1rem menjadi 1.05rem */
    font-weight: 600;
    color: #333;
    margin-bottom: 0;
    line-height: 1.4;
}
/* Tombol Artikel Lainnya */
.btn-artikel-lainnya {
    background: white;
    /* Border dengan gradient ungu-biru */
    border: 2px solid transparent; 
    border-radius: 50px;
    font-weight: 600;
    color: #5e35b1; 
    padding: 10px 30px;
    display: inline-block;
    text-decoration: none;
    margin-top: 30px; 
    transition: all 0.3s;
    /* Trik untuk border gradient */
    background-image: linear-gradient(var(--bg-light), var(--bg-light)), 
                      
    background-origin: border-box;
    background-clip: content-box, border-box;
}
.btn-artikel-lainnya:hover {
    color: #42a5f5;
    box-shadow: 0 0 10px rgba(94, 53, 177, 0.3);
}

/* Hubungi Kami Section */
#hubungi {
    padding: 80px 0;
    background-color: white; /* Latar belakang putih */
    text-align: center;
}
#hubungi .hubungi-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: #333;
    margin-bottom: 50px;
}
#hubungi .kantor-pusat-title {
    font-size: 1.5rem;
    font-weight: 600;
    color: #555;
    margin-bottom: 20px;
}
#hubungi p {
    font-size: 1.1rem;
    color: #666;
    margin-bottom: 10px;
    line-height: 1.6;
}

/* Tombol Lokasi Kami dan Kirim Pesan */
.hubungi-buttons {
    margin-top: 40px;
}
.btn-lokasi {
    background: linear-gradient(90deg, #5e35b1 0%, #42a5f5 100%); 
    color: white;
    border: none;
    padding: 12px 30px;
    border-radius: 50px;
    font-weight: 600;
    text-decoration: none;
    margin-right: 15px;
    transition: opacity 0.3s;
}
.btn-lokasi:hover {
    opacity: 0.9;
}
.btn-kirim-pesan {
    background: white;
    border: 1px solid #42a5f5; /* Border biru muda */
    color: #42a5f5;
    padding: 12px 30px;
    border-radius: 50px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s;
}
.btn-kirim-pesan:hover {
    background-color: #f0f8ff;
    color: #337ab7;
}
 /* ===== FOOTER ===== */
    footer {
      background: linear-gradient(90deg, #2b003f, #3b1fa8, #5b8de6);
      color: white;
      text-align: center;
      padding: 20px 10px;
      font-size: 0.95rem;
    }



/* Responsive adjustments */
@media (max-width: 992px) {
    .consult-banner {
        flex-direction: column;
        text-align: center;
        gap: 20px;
    }
    .consult-banner .btn-konsultasi {
        width: 100%;
    }
    .mitra-logo-box {
        height: 80px; /* DIUBAH: Menyesuaikan tinggi kotak logo mitra di responsive */
    }
    /* Ubah layout artikel menjadi 1 kolom di layar kecil */
    #artikel .col-lg-6 {
        width: 100%;
    }
}
@media (max-width: 576px) {
    .hubungi-buttons {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }
    .btn-lokasi, .btn-kirim-pesan {
        margin: 0;
        width: 80%; /* Agar tombol tidak terlalu lebar */
        margin: 0 auto;
    }
    .service-card {
        height: 180px; /* DIUBAH: Menyesuaikan tinggi kartu layanan di layar sangat kecil */
    }
    .service-card-content {
        font-size: 1rem; /* DIUBAH: Menyesuaikan ukuran font kartu layanan di layar sangat kecil */
    }
    .artikel-img-container {
        padding-top: 60%; /* DIUBAH: Mengembalikan rasio yang sedikit lebih tinggi untuk artikel di layar sangat kecil agar tetap terlihat */
    }
    .artikel-content h5 {
        font-size: 1rem; /* DIUBAH: Menyesuaikan ukuran font judul artikel di layar sangat kecil */
    }
}
    </style>
</head>

<body>

    <!-- ===== NAVBAR ===== -->
<nav class="navbar">
  <div class="logo">klug</div>

  <ul class="menu">
    <li><a href="#" class="active">Home</a></li>
    <li><a href="#">Tentang Kami</a></li>
    <li><a href="#">Layanan Kami</a></li>
    <li><a href="#">Artikel</a></li>
    <li><a href="#">Hubungi Kami</a></li>
  </ul>

  <div class="right-section">
    <div class="search-box">
      <i class="fa-solid fa-magnifying-glass"></i>
      <input type="text" placeholder="Ketik pencarian" />
    </div>
    <button class="btn-online">DAFTAR ON-LINE</button>
  </div>
</nav>

    <section id="home" class="d-flex align-items-end">
        <div class="container-fluid position-relative">
            <div class="hero-box-klug">
                <h1>INGIN KULIAH DAN BERKARIR<br>DI LUAR NEGERI ?</h1>
                <a href="#" class="btn btn-sm btn-selengkapnya">SELENGKAPNYA</a>
            </div>

            <div class="prototype-controls">
                <button class="btn btn-light btn-sm me-2"> Menu</button>
                <button class="btn btn-light btn-sm me-2"> Handoff</button>
                <button class="btn btn-light btn-sm test-btn">Test this prototype</button>
            </div>
        </div>
    </section>

    <section id="tentang" class="text-center">
        <div class="container">
            <h2 class="section-title">TENTANG KAMI</h2>
            <p class="lead">
                INAKLUG adalah Konsultan Pendidikan Internasional di Indonesia yang sudah 
                memberangkatkan lebih dari 3000 mahasiswa Indonesia yang ingin kuliah, perjalanan 
                wisata dan berkarir di negara maju di dunia.
            </p>
        </div>
    </section>

    <section id="layanan" class="text-center">
        <div class="container">
            <h2 class="section-title">LAYANAN KAMI</h2>
            <div class="row justify-content-center">
                
                <div class="col-lg-4 col-md-6 col-sm-10">
                    <div class="service-card">
                        <div class="service-card-bg" style="background-image: url('../image/s3.jpg');"></div>
                        <div class="service-card-overlay"></div>
                        <div class="service-card-content">Studi S1 - Bachelor</div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-10">
                    <div class="service-card">
                        <div class="service-card-bg" style="background-image: url('../image/wisuda.png');"></div>
                        <div class="service-card-overlay"></div>
                        <div class="service-card-content">Studi S2 - Master</div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-10">
                    <div class="service-card">
                        <div class="service-card-bg" style="background-image: url('../image/wisudaaa.jpg');"></div>
                        <div class="service-card-overlay"></div>
                        <div class="service-card-content">Studi S3 - Ph.D</div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-10">
                    <div class="service-card">
                        <div class="service-card-bg" style="background-image: url('../image/kursus.png');"></div>
                        <div class="service-card-overlay"></div>
                        <div class="service-card-content">Konsultasi Karir</div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-10">
                    <div class="service-card">
                        <div class="service-card-bg" style="background-image: url('../image/studytour.png');"></div>
                        <div class="service-card-overlay"></div>
                        <div class="service-card-content">Bantuan Visa & Dokumen</div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-10">
                    <div class="service-card">
                        <div class="service-card-bg" style="background-image: url('../image/doctor.jpg');"></div>
                        <div class="service-card-overlay"></div>
                        <div class="service-card-content">Pelatihan Bahasa</div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    
    <section id="mitra">
        <div class="container">
            <h2 class="section-title">MITRA KAMI</h2>
            <div class="row justify-content-center">
                
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="mitra-logo-box">
                        <img src="../image/aviation.jpg" alt="Logo Mitra 1">
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="mitra-logo-box">
                        <img src="../image/adrew.png" alt="Logo Mitra 2">
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="mitra-logo-box">
                        <img src="../image/htw.png" alt="Logo Mitra 3">
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="mitra-logo-box">
                        <img src="../image/studi.jpg" alt="Logo Mitra 4">
                    </div>
                </div>
            </div>
        </div>

        <div class="container mt-5">
            <div class="consult-banner">
                <div class="consult-text">
                    <h3>GRATIS KONSELING STUDI DI LUAR NEGERI !!!</h3>
                    <p>Konsultasi seputar kuliah / bekerja di Luar Negeri</p>
                </div>
                <a href="#" class="btn btn-konsultasi">MULAI KONSULTASI <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chevron-down" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"/></svg></a>
            </div>
        </div>
    </section>

    <section id="artikel">
        <div class="container">
            <h2 class="section-title">ARTIKEL TERBARU</h2>
            <div class="row justify-content-center">
                
                <div class="col-lg-6 col-md-8">
                    <a href="#" class="text-decoration-none">
                        <div class="artikel-card">
                            <div class="artikel-img-container">
                                <img src="../image/studijerman.png" alt="5 Fakta yang Harus Kamu Ketahui Sebelum Studi ke Jerman" class="artikel-img">
                            </div>
                            <div class="artikel-content">
                                <h5>5 Fakta yang Harus Kamu Ketahui Sebelum Studi ke Jerman</h5>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-6 col-md-8">
                    <a href="#" class="text-decoration-none">
                        <div class="artikel-card">
                            <div class="artikel-img-container">
                                <img src="../image/korona.png" alt="Uni Eropa Menghadapi Virus Korona" class="artikel-img">
                            </div>
                            <div class="artikel-content">
                                <h5>Uni Eropa Menghadapi Virus Korona</h5>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-6 col-md-8">
                    <a href="#" class="text-decoration-none">
                        <div class="artikel-card">
                            <div class="artikel-img-container">
                                <img src="../image/bahasajerman.png" alt="Judul Artikel Bawah Kiri" class="artikel-img">
                            </div>
                            <div class="artikel-content">
                                <h5>Judul Artikel Bawah Kiri</h5>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-lg-6 col-md-8">
                    <a href="#" class="text-decoration-none">
                        <div class="artikel-card">
                            <div class="artikel-img-container">
                                <img src="../image/gatescambride.png" alt="Judul Artikel Bawah Kanan" class="artikel-img">
                            </div>
                            <div class="artikel-content">
                                <h5>Judul Artikel Bawah Kanan</h5>
                            </div>
                        </div>
                    </a>
                </div>

            </div>
            
            <a href="#" class="btn-artikel-lainnya">ARTIKEL LAINNYA</a>
        </div>
    </section>

    <section id="hubungi">
        <div class="container">
            <h2 class="hubungi-title">HUBUNGI KAMI</h2>
            
            <h3 class="kantor-pusat-title">KANTOR PUSAT</h3>
            
            <p>Gedung Ir. H. M. Suseno - JL. R.P Soeroso No.6, Menteng, Jakarta Pusat</p>
            <p>Phone : (+62 21) 398 38706 - Fax: (+62 21) 316 1701</p>
            <p>Hotline: +6281519040071 / +62811998167</p>
            
            <div class="hubungi-buttons">
                <a href="#" class="btn-lokasi">LOKASI KAMI</a>
                <a href="#" class="btn-kirim-pesan">KIRIM PESAN</a>
            </div>
        </div>
    </section>


<!-- ===== FOOTER ===== -->
  <footer>
    Copyright ©️ 2020 - Inaklug Indonesia | Hak cipta dilindungi undang-undang
  </footer>
</body>
</html>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>