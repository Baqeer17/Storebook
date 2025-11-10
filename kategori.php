<?php
session_start();
require 'koneksi.php';

// Hitung jumlah item di keranjang
$jumlah_item_keranjang = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;

// Ambil ID kategori dari URL dan pastikan aman
$id_kategori_aktif = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil semua kategori untuk ditampilkan di sidebar
$semua_kategori = [];
$query_semua_kategori = "SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori ASC";
$result_semua_kategori = mysqli_query($koneksi, $query_semua_kategori);
if ($result_semua_kategori) {
    while ($row = mysqli_fetch_assoc($result_semua_kategori)) {
        $semua_kategori[] = $row;
    }
}

// Jika tidak ada ID Kategori di URL, ambil kategori pertama sebagai default
if ($id_kategori_aktif === 0 && !empty($semua_kategori)) {
    $id_kategori_aktif = $semua_kategori[0]['id_kategori'];
}

// Ambil nama kategori aktif untuk judul
$nama_kategori_aktif = 'Kategori';
foreach ($semua_kategori as $kat) {
    if ($kat['id_kategori'] == $id_kategori_aktif) {
        $nama_kategori_aktif = $kat['nama_kategori'];
        break;
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori: <?php echo htmlspecialchars($nama_kategori_aktif); ?></title>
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

        /* --- LAYOUT UTAMA DENGAN SIDEBAR --- */
        .page-title {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 2rem;
        }

        .main-layout {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 2rem;
            align-items: flex-start;
            padding: 40px 0;
        }

        /* --- SIDEBAR KATEGORI --- */
        .category-sidebar {
            background: var(--background-white);
            border-radius: 16px;
            box-shadow: var(--shadow-sm);
            overflow: hidden;
        }

        .sidebar-title {
            font-size: 18px;
            font-weight: 600;
            padding: 1.5rem;
            border-bottom: 1px solid var(--border-light);
        }

        .category-list {
            list-style: none;
        }

        .category-list a {
            display: block;
            padding: 1rem 1.5rem;
            text-decoration: none;
            color: var(--text-dark);
            font-weight: 500;
            border-bottom: 1px solid var(--border-light);
            transition: background-color 0.2s;
        }

        .category-list a:hover {
            background-color: var(--background-light);
        }

        .category-list a.active {
            background-color: var(--secondary-blue);
            color: var(--primary-dark-blue);
            font-weight: 600;
        }

        .category-list li:last-child a {
            border-bottom: none;
        }

        /* --- PRODUCT GRID --- */
        .product-container h2 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 1.5rem;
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

        .empty-state {
            text-align: center;
            color: var(--text-light);
            padding: 4rem;
            background-color: var(--background-white);
            border-radius: 16px;
            grid-column: 1 / -1;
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

        .category-dropdown {
            display: none;
        }

        @media (max-width: 992px) {
            .main-layout {
                grid-template-columns: 1fr;
            }

            .category-sidebar {
                display: none;
            }

            .category-dropdown {
                display: block;
                margin-bottom: 2rem;
                position: relative;
            }

            .category-dropdown select {
                width: 100%;
                padding: 14px;
                font-size: 16px;
                font-weight: 500;
                border: 2px solid var(--border-light);
                border-radius: 8px;
                background-color: white;
                -webkit-appearance: none;
                -moz-appearance: none;
                appearance: none;
                cursor: pointer;
            }

            .dropdown-arrow {
                position: absolute;
                right: 15px;
                top: 50%;
                transform: translateY(-50%);
                pointer-events: none;
            }
        }

        @media (max-width: 768px) {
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
        <div class="container">
            <div class="main-layout">
                <!-- Kolom Sidebar Kategori (Desktop) -->
                <aside class="category-sidebar">
                    <h3 class="sidebar-title">Semua Kategori</h3>
                    <ul class="category-list">
                        <?php foreach ($semua_kategori as $kat): ?>
                            <li>
                                <a href="kategori.php?id=<?php echo $kat['id_kategori']; ?>" class="<?php echo ($kat['id_kategori'] == $id_kategori_aktif) ? 'active' : ''; ?>">
                                    <?php echo htmlspecialchars($kat['nama_kategori']); ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </aside>

                <!-- Kolom Konten Produk -->
                <div class="product-container">
                    <h1 class="page-title"><?php echo htmlspecialchars($nama_kategori_aktif); ?></h1>

                    <!-- Dropdown Kategori (Mobile/Tablet) -->
                    <div class="category-dropdown">
                        <select onchange="if (this.value) window.location.href=this.value;">
                            <?php foreach ($semua_kategori as $kat): ?>
                                <option value="kategori.php?id=<?php echo $kat['id_kategori']; ?>" <?php echo ($kat['id_kategori'] == $id_kategori_aktif) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($kat['nama_kategori']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="dropdown-arrow">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M4 6L8 10L12 6" stroke="#64748B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                    </div>

                    <div class="book-grid">
                        <?php
                        $stmt_buku = mysqli_prepare($koneksi, "SELECT * FROM buku WHERE id_kategori = ?");
                        mysqli_stmt_bind_param($stmt_buku, "i", $id_kategori_aktif);
                        mysqli_stmt_execute($stmt_buku);
                        $result_buku = mysqli_stmt_get_result($stmt_buku);

                        if (mysqli_num_rows($result_buku) > 0) {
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
                        <?php
                            }
                        } else {
                            echo "<div class='empty-state'><p>Belum ada buku dalam kategori ini.</p></div>";
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-bottom">
                <p>&copy; <?php echo date("Y"); ?> Storebook. Semua Hak Cipta Dilindungi.</p>
            </div>
        </div>
    </footer>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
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
        });
    </script>
</body>

</html>