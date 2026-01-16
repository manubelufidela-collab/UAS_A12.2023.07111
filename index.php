<?php
include "koneksi.php";
$dataProduk = mysqli_query($koneksi, "SELECT * FROM produk");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Happy Paws Petshop</title>
    <link rel="stylesheet" href="css/style4.css">
    <script type="text/javascript" src="js/atur1.js"></script>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="logo">🐾 Happy Paws</div>
        <nav id="nav-menu">
            <ul>
                <li><a href="#home">Beranda</a></li>
                <li><a href="#about">Tentang</a></li>
                <li><a href="#services">Layanan</a></li>
                <li><a href="#products">Produk</a></li>
                <li><a href="#contact">Kontak</a></li>
                <li><a href="promo.php">Promo</a></li>
                <li><a href="tambahProduk.php">Tambah Produk</a></li>
            </ul>
        </nav>
        <div class="menu-toggle" id="menu-toggle">☰</div>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <h1>Selamat Datang di Happy Paws!</h1>
        <p>Tempat terbaik untuk kebutuhan hewan peliharaan Anda.</p>
        <a href="#products" class="btn">Lihat Produk</a>
    </section>

    <style>
     /* Hero Section */ 
     .hero { background: url(asset/anabul.jpg) center/cover no-repeat;
      color: white; 
      text-align: center;
      padding: 120px 20px; 
      } 
      .hero h1 { 
      font-size: 3em; 
      margin-bottom: 10px; 
      } 
      .hero p { 
      font-size: 1.2em; 
      margin-bottom: 20px; 
      } 
      .btn { 
       background-color: #f4a261; 
       color: white; 
       padding: 12px 24px; 
       border-radius: 8px; 
       text-decoration: none; 
       font-weight: 600; 
       transition: background 0.3s; 
       } 
       </style>

    <!-- About Section -->
    <section id="about" class="about">
        <h2>Tentang Kami</h2>
        <p>
            Happy Paws Petshop berdiri sejak 2015 dan menyediakan berbagai kebutuhan hewan 
            peliharaan seperti makanan, aksesoris, serta layanan grooming. 
            Kami berkomitmen memberikan yang terbaik bagi Anda dan hewan kesayangan Anda.
        </p>
    </section>

    <!-- Services Section -->
    <section id="services" class="services">
        <h2>Layanan Kami</h2>
        <div class="service-container">
            <div class="service">
                <img src="asset/cat grooming.jpg" alt="Grooming">
                <h3>Grooming</h3>
                <p>Layanan perawatan lengkap agar hewan tetap bersih dan sehat.</p>
            </div>
            <div class="service">
                <img src="asset/konsultasi.jpg" alt="Konsultasi">
                <h3>Konsultasi Dokter Hewan</h3>
                <p>Periksa kesehatan hewan peliharaan dengan dokter berpengalaman.</p>
            </div>
            <div class="service">
                <img src="asset/pet hotel.jpg" alt="Pet Hotel">
                <h3>Pet Hotel</h3>
                <p>Titipkan hewan Anda dengan aman saat Anda bepergian.</p>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section id="products" class="products">
        <h2>Produk Unggulan</h2>
        <div class="product-container">

            <?php if (mysqli_num_rows($dataProduk) > 0) { ?>
                <?php while ($row = mysqli_fetch_assoc($dataProduk)) { ?>
                    <div class="product-card">
                        <img src="asset/<?= htmlspecialchars($row['gambar']) ?: 'default.png'; ?>" 
                             alt="<?= htmlspecialchars($row['nama_produk']); ?>">

                        <h3><?= htmlspecialchars($row['nama_produk']); ?></h3>
                        <p>Rp <?= number_format((int)$row['harga']); ?></p>
                        <button>Beli Sekarang</button>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <p>Belum ada produk.</p>
            <?php } ?>

        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact">
        <h2>Hubungi Kami</h2>
        <p>📍 Jl. Mawar No. 12, Semarang</p>
        <p>📞 08xx-xxxx-xxxx</p>
        <p>📧 happypaws@gmail.com</p>
    </section>

    <!-- Footer -->
    <footer>
        <p>© 2025 Happy Paws Petshop | Semua Hak Dilindungi</p>
    </footer>
    <p>NAMA: SESILIA FIDELA MANUBELU</p>
    <p>NIM : A12.2023.07111</p>

    <!-- Script Menu Responsif -->
    <script>
        const menuToggle = document.getElementById('menu-toggle');
        const navMenu = document.getElementById('nav-menu');

        menuToggle.addEventListener('click', () => {
            navMenu.classList.toggle('active');
        });
    </script>
</body>
</html>
