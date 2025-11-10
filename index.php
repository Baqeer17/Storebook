<?php
session_start();
require 'koneksi.php';

// Hitung jumlah item unik di keranjang
$jumlah_item_keranjang = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Storebook - Toko Buku Online Terlengkap</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #2563eb;
            --primary-dark-blue: #1d4ed8;
            --secondary-blue: #dbeafe;
            --text-dark: #1e293b;
            --text-light: #64748b;
            --background-light: #f1f5f9;
            --background-white: #ffffff;
            --border-light: #e5e7eb;
            --success-green: #10b981;
            --shadow-sm: 0 4px 6px -1px rgb(0 0 0 / 0.07);
            --shadow-md: 0 10px 15px -3px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 20px 25px -5px rgb(0 0 0 / 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            background-color: var(--background-light);
            color: var(--text-dark);
        }

        .container {
            max-width: 1240px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* --- [BARU] ANIMASI LOADING --- */
        .loader-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--background-white);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 1.5rem;
            z-index: 9999;
            transition: opacity 0.5s ease, visibility 0.5s ease;
            opacity: 1;
            visibility: visible;
        }

        .loader-overlay.hidden {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        .loader-book {
            width: 80px;
            height: 60px;
            position: relative;
            perspective: 150px;
        }

        .loader-book .page {
            width: 40px;
            height: 60px;
            position: absolute;
            top: 0;
            right: 0;
            transform-origin: left center;
            border-top-right-radius: 5px;
            border-bottom-right-radius: 5px;
            background: #e0e0e0;
        }

        .loader-book .page:nth-child(1) {
            background: var(--primary-dark-blue);
            border-radius: 5px;
            width: 80px;
            right: auto;
            left: 0;
        }

        .loader-book .page:nth-child(2) {
            animation: page-turn 1.6s cubic-bezier(0, 0.39, 1, 0.68) infinite;
        }

        .loader-book .page:nth-child(3) {
            animation: page-turn 1.6s cubic-bezier(0, 0.39, 1, 0.68) infinite 0.25s;
        }

        .loader-book .page:nth-child(4) {
            animation: page-turn 1.6s cubic-bezier(0, 0.39, 1, 0.68) infinite 0.5s;
        }

        .loader-text {
            color: var(--text-light);
            font-weight: 500;
        }

        @keyframes page-turn {
            0% {
                transform: rotateY(0deg);
            }

            25% {
                transform: rotateY(-180deg);
            }

            100% {
                transform: rotateY(-180deg);
            }
        }

        /* --- HEADER STYLES --- */
        .header {
            background: var(--background-white);
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: var(--shadow-sm);
        }

        .header-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 80px;
            gap: 1rem;
        }

        .logo {
            font-size: 24px;
            font-weight: 700;
            text-decoration: none;
            color: var(--primary-dark-blue);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo span {
            transition: max-width 0.4s ease, opacity 0.3s ease;
            max-width: 120px;
            white-space: nowrap;
            overflow: hidden;
        }

        .search-container {
            flex: 1;
            max-width: 500px;
            position: relative;
            transition: all 0.4s ease;
        }

        .search-box {
            width: 100%;
            padding: 12px 50px 12px 20px;
            border: 2px solid var(--border-light);
            border-radius: 999px;
            font-size: 16px;
        }

        .search-btn {
            position: absolute;
            right: 7px;
            top: 50%;
            transform: translateY(-50%);
            background: var(--primary-blue);
            border: none;
            border-radius: 50%;
            width: 36px;
            height: 36px;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .action-btn {
            color: var(--text-light);
            text-decoration: none;
            font-weight: 500;
            padding: 8px 16px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .action-btn.primary {
            background-color: var(--primary-blue);
            color: white;
        }

        .cart-btn {
            position: relative;
        }

        .cart-count {
            background: #ef4444;
            color: white;
            font-size: 11px;
            font-weight: 600;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: absolute;
            top: -5px;
            right: -8px;
        }

        /* --- HERO SECTION --- */
        .hero {
            background-image: linear-gradient(45deg, var(--primary-dark-blue) 0%, var(--primary-blue) 100%);
            color: white;
            padding: 120px 0;
        }

        .hero-content {
            text-align: center;
        }

        .hero-text h1 {
            font-size: 52px;
            font-weight: 700;
            margin-bottom: 1.5rem;
        }

        .hero-text p {
            font-size: 18px;
            margin: 0 auto 2.5rem;
            opacity: 0.8;
            max-width: 600px;
        }

        .btn {
            padding: 14px 32px;
            border-radius: 999px;
            font-size: 16px;
            font-weight: 600;
            text-decoration: none;
        }

        .btn.btn-light {
            background: var(--background-white);
            color: var(--primary-blue);
        }

        /* --- KONTEN UTAMA & BOOK CARD --- */
        .section {
            padding: 80px 0;
        }

        .section-title {
            text-align: center;
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 4rem;
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1.5rem;
        }

        .category-card {
            background: var(--background-white);
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
            text-decoration: none;
            color: var(--text-dark);
            box-shadow: var(--shadow-sm);
            transition: all 0.3s;
        }

        .category-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-md);
        }

        .category-icon {
            color: var(--primary-blue);
            margin-bottom: 1rem;
        }

        .category-name {
            font-size: 18px;
            font-weight: 600;
        }

        .book-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 1.5rem;
        }

        .book-card {
            background: var(--background-white);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .book-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-lg);
        }

        .book-card-image {
            height: 280px;
            overflow: hidden;
        }

        .book-card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .book-info {
            padding: 1.25rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .book-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 0.5rem;
            flex-grow: 1;
        }

        .book-author {
            color: var(--text-light);
            font-size: 14px;
            margin-bottom: 1rem;
        }

        .book-price {
            font-size: 18px;
            font-weight: 700;
            color: var(--primary-blue);
            margin-bottom: 1rem;
        }

        .book-card-link {
            text-decoration: none;
            color: inherit;
        }

        .add-to-cart-btn {
            width: 100%;
            background: var(--primary-blue);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease;
            margin-top: auto;
            font-size: 14px;
        }

        .add-to-cart-btn:hover {
            background: var(--primary-dark-blue);
        }

        /* --- FOOTER STYLES --- */
        .footer {
            background: #111827;
            color: #9ca3af;
            padding: 80px 0 40px;
        }

        .footer-bottom {
            border-top: 1px solid #374151;
            padding-top: 2rem;
            text-align: center;
        }

        /* --- MEDIA QUERIES UNTUK RESPONSIVE --- */
        .menu-toggle {
            display: none;
        }

        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background-color: var(--primary-blue);
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            box-shadow: var(--shadow-md);
            opacity: 0;
            visibility: hidden;
            transform: translateY(20px);
            transition: opacity 0.3s ease, visibility 0.3s ease, transform 0.3s ease;
            z-index: 999;
        }

        .back-to-top.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        @media (max-width: 768px) {
            .hero-text h1 {
                font-size: 40px;
            }

            .header-content {
                flex-wrap: nowrap;
                gap: 0.5rem;
            }

            .logo {
                flex-shrink: 0;
            }

            .header-actions,
            .menu-toggle {
                transition: max-width 0.4s ease, opacity 0.3s ease;
                max-width: 150px;
                overflow: hidden;
                white-space: nowrap;
            }

            .header-content.search-active .logo span,
            .header-content.search-active .header-actions,
            .header-content.search-active .menu-toggle {
                max-width: 0;
                opacity: 0;
                margin-left: -1rem;
            }

            .header-content.search-active .search-container {
                max-width: 100%;
            }

            .menu-toggle {
                display: block;
                background: none;
                border: none;
                font-size: 28px;
                cursor: pointer;
                flex-shrink: 0;
                padding: 0;
            }

            .header-actions {
                display: none;
            }

            .header-actions.active {
                display: flex;
                position: absolute;
                top: 75px;
                left: 0;
                width: 100%;
                background: var(--background-white);
                box-shadow: var(--shadow-md);
                flex-direction: column;
                padding: 1rem;
                gap: 0.5rem;
                z-index: 998;
            }

            .header-actions.active .action-btn {
                width: 100%;
                justify-content: center;
                padding: 12px;
            }
        }
    </style>
</head>

<body>
    <!-- [BARU] Elemen HTML untuk Animasi Loading -->
    <div class="loader-overlay" id="loader">
        <div class="loader-book">
            <div class="page"></div>
            <div class="page"></div>
            <div class="page"></div>
            <div class="page"></div>
        </div>
        <p class="loader-text">Memuat Storebook...</p>
    </div>

    <header class="header">
        <div class="container">
            <div class="header-content">
                <a href="index.php" class="logo">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                    </svg>
                    <span>Storebook</span>
                </a>
                <form action="pencarian.php" method="GET" class="search-container">
                    <input type="text" name="keyword" class="search-box" placeholder="Cari judul..." required>
                    <button type="submit" class="search-btn" aria-label="Cari">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </button>
                </form>
                <button class="menu-toggle" aria-label="Buka menu">☰</button>
                <div class="header-actions">
                    <a href="#" class="action-btn">Masuk</a>
                    <a href="#" class="action-btn primary">Daftar</a>
                    <a href="keranjang.php" class="action-btn cart-btn" aria-label="Keranjang Belanja">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="9" cy="21" r="1"></circle>
                            <circle cx="20" cy="21" r="1"></circle>
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                        </svg>
                        <?php if ($jumlah_item_keranjang > 0): ?>
                            <span class="cart-count"><?php echo $jumlah_item_keranjang; ?></span>
                        <?php endif; ?>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="container">
                <div class="hero-content">
                    <div class="hero-text">
                        <h1>Temukan Dunia dalam Setiap Halaman Buku</h1>
                        <p>Jelajahi ribuan koleksi buku terbaik dari penulis favoritmu. Pengiriman cepat, harga hemat, kualitas terjamin.</p>
                        <a href="jelajahi.php" class="btn btn-light">Mulai Jelajah</a>
                    </div>
                </div>
            </div>
        </section>

        <section id="categories" class="section">
            <div class="container">
                <h2 class="section-title">Telusuri Kategori Populer</h2>
                <div class="category-grid">
                    <?php
                    $query_kategori = "SELECT * FROM kategori LIMIT 6";
                    $result_kategori = mysqli_query($koneksi, $query_kategori);
                    while ($kategori = mysqli_fetch_assoc($result_kategori)) {
                    ?>
                        <a href="kategori.php?id=<?php echo $kategori['id_kategori']; ?>" class="category-card">
                            <div class="category-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                                </svg>
                            </div>
                            <div class="category-name"><?php echo htmlspecialchars($kategori['nama_kategori']); ?></div>
                        </a>
                    <?php } ?>
                </div>
            </div>
        </section>

        <section id="featured" class="section" style="background-color: #f1f5f9;">
            <div class="container">
                <h2 class="section-title">Rekomendasi Pilihan Untukmu</h2>
                <div class="book-grid">
                    <?php
                    $query_buku = "SELECT * FROM buku LIMIT 8";
                    $result_buku = mysqli_query($koneksi, $query_buku);
                    while ($buku = mysqli_fetch_assoc($result_buku)) {
                    ?>
                        <div class="book-card">
                            <a href="detail-produk.php?id=<?php echo $buku['id_buku']; ?>" class="book-card-link">
                                <div class="book-card-image">
                                    <img src="assets/images/<?php echo htmlspecialchars($buku['gambar_sampul']); ?>" alt="<?php echo htmlspecialchars($buku['judul']); ?>" loading="lazy">
                                </div>
                            </a>
                            <div class="book-info">
                                <a href="detail-produk.php?id=<?php echo $buku['id_buku']; ?>" class="book-card-link">
                                    <h3 class="book-title"><?php echo htmlspecialchars($buku['judul']); ?></h3>
                                    <p class="book-author"><?php echo htmlspecialchars($buku['penulis']); ?></p>
                                </a>
                                <p class="book-price">Rp <?php echo number_format($buku['harga']); ?></p>
                                <form action="cart_action.php" method="POST">
                                    <input type="hidden" name="id_buku" value="<?php echo $buku['id_buku']; ?>">
                                    <input type="hidden" name="kuantitas" value="1">
                                    <input type="hidden" name="action" value="add">
                                    <button type="submit" class="add-to-cart-btn">Tambah ke Keranjang</button>
                                </form>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-bottom">
                <p>&copy; <?php echo date("Y"); ?> Storebook. Semua Hak Cipta Dilindungi.</p>
            </div>
        </div>
    </footer>
    <a href="#" id="backToTopBtn" class="back-to-top" title="Kembali ke atas">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="m18 15-6-6-6 6" />
        </svg>
    </a>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // --- [BARU] Logika untuk menyembunyikan loader ---
            const loader = document.getElementById('loader');
            window.addEventListener('load', function() {
                if (loader) {
                    loader.classList.add('hidden');
                }
            });

            const menuToggle = document.querySelector('.menu-toggle');
            const headerActions = document.querySelector('.header-actions');
            const searchBox = document.querySelector('.search-box');
            const headerContent = document.querySelector('.header-content');

            // --- Menu Toggle ---
            if (menuToggle) {
                menuToggle.addEventListener('click', function() {
                    headerActions.classList.toggle('active');
                    const isOpen = headerActions.classList.contains('active');
                    this.innerHTML = isOpen ? '✕' : '☰';
                    this.setAttribute('aria-label', isOpen ? 'Tutup menu' : 'Buka menu');
                });
            }

            // --- Search Focus Animation for Mobile ---
            if (searchBox && window.innerWidth <= 768) {
                searchBox.addEventListener('focus', function() {
                    headerContent.classList.add('search-active');
                });
                searchBox.addEventListener('blur', function() {
                    headerContent.classList.remove('search-active');
                });
            }
            const backToTopButton = document.getElementById('backToTopBtn');

            if (backToTopButton) {
                // Tampilkan tombol saat pengguna scroll ke bawah
                window.addEventListener('scroll', function() {
                    if (window.pageYOffset > 300) { // Muncul setelah scroll 300px
                        backToTopButton.classList.add('show');
                    } else {
                        backToTopButton.classList.remove('show');
                    }
                });

                // Scroll ke atas saat tombol diklik
                backToTopButton.addEventListener('click', function(e) {
                    e.preventDefault();
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                });
            }
        });
    </script>
</body>

</html>