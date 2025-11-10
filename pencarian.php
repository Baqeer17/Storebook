<?php
session_start();
require 'koneksi.php';

// Hitung jumlah item di keranjang
$jumlah_item_keranjang = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;

// Ambil kata kunci pencarian dari URL dan pastikan aman
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pencarian untuk "<?php echo htmlspecialchars($keyword); ?>"</title>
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

        /* --- KONTEN UTAMA --- */
        .section {
            padding: 40px 0;
        }

        .section-title {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 2rem;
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

            /* State ketika search aktif */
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

            /* State menu dropdown */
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
                    <input type="text" name="keyword" class="search-box" placeholder="Cari judul..." value="<?php echo htmlspecialchars($keyword); ?>" required>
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
        <section class="section">
            <div class="container">
                <h1 class="section-title">Hasil Pencarian untuk "<?php echo htmlspecialchars($keyword); ?>"</h1>
                <div class="book-grid">
                    <?php
                    if (!empty($keyword)) {
                        $search_keyword = "%" . $keyword . "%";
                        $stmt_buku = mysqli_prepare($koneksi, "SELECT * FROM buku WHERE judul LIKE ? OR penulis LIKE ?");
                        mysqli_stmt_bind_param($stmt_buku, "ss", $search_keyword, $search_keyword);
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
                            echo "<div class='empty-state'><p>Tidak ada buku yang cocok dengan kata kunci pencarian Anda.</p></div>";
                        }
                    } else {
                        echo "<div class='empty-state'><p>Silakan masukkan kata kunci untuk memulai pencarian.</p></div>";
                    }
                    ?>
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