<?php
session_start();
require 'koneksi.php';

// --- BAGIAN LOGIKA UNTUK FILTER DAN SORTING ---

// 1. Ambil nilai filter dari URL (metode GET)
$filter_kategori = isset($_GET['kategori']) ? (int)$_GET['kategori'] : 0;
$sort_order = isset($_GET['sort']) ? $_GET['sort'] : 'terbaru';

// 2. Bangun query SQL dasar
$sql = "SELECT * FROM buku";
$where_clauses = [];
$params = [];
$types = '';

// 3. Tambahkan kondisi WHERE jika ada filter kategori yang dipilih
if ($filter_kategori > 0) {
    $where_clauses[] = "id_kategori = ?";
    $params[] = $filter_kategori;
    $types .= 'i'; // 'i' untuk integer
}

if (!empty($where_clauses)) {
    $sql .= " WHERE " . implode(" AND ", $where_clauses);
}

// 4. Tambahkan kondisi ORDER BY sesuai pilihan sorting
switch ($sort_order) {
    case 'populer':
        $sql .= " ORDER BY jumlah_terjual DESC";
        break;
    case 'harga_asc':
        $sql .= " ORDER BY harga ASC";
        break;
    case 'harga_desc':
        $sql .= " ORDER BY harga DESC";
        break;
    case 'terbaru':
    default:
        $sql .= " ORDER BY tanggal_terbit DESC";
        break;
}

// 5. Eksekusi query dengan prepared statement untuk keamanan
$stmt = mysqli_prepare($koneksi, $sql);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$result_buku = mysqli_stmt_get_result($stmt);

// Ambil semua kategori untuk ditampilkan di dropdown filter
$result_kategori = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori ASC");

$jumlah_item_keranjang = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Jelajahi Semua Buku - Storebook</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Salin semua CSS dari index.php ke sini, lalu tambahkan CSS di bawah ini */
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
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--background-light);
            color: var(--text-dark);
            margin: 0;
        }

        .container {
            max-width: 1240px;
            margin: 0 auto;
            padding: 0 24px;
        }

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
        }

        .logo {
            font-size: 24px;
            font-weight: 700;
            text-decoration: none;
            color: var(--primary-dark-blue);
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
            display: flex;
            flex-direction: column;
        }

        .book-card-image {
            height: 280px;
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

        .book-price {
            font-size: 18px;
            font-weight: 700;
            color: var(--primary-blue);
            margin-bottom: 1rem;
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
            margin-top: auto;
        }

        .book-card-link {
            text-decoration: none;
            color: inherit;
        }

        .book-author {
            color: var(--text-light);
            font-size: 14px;
            margin-bottom: 1rem;
        }

        /* --- CSS BARU UNTUK FILTER --- */
        .filter-bar {
            background-color: var(--background-white);
            padding: 1.5rem 2rem;
            border-radius: 12px;
            margin-bottom: 3rem;
            box-shadow: var(--shadow-sm);
        }

        .filter-form {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            flex-wrap: wrap;
            /* Agar responsif di layar kecil */
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .filter-group label {
            font-weight: 600;
            font-size: 14px;
        }

        .filter-select {
            padding: 10px 14px;
            border-radius: 8px;
            border: 2px solid var(--border-light);
            font-size: 16px;
            min-width: 200px;
            /* Lebar minimum dropdown */
        }

        .filter-btn {
            padding: 12px 24px;
            border: none;
            background-color: var(--primary-blue);
            color: white;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            margin-left: auto;
            /* Mendorong tombol ke kanan */
        }
    </style>
</head>

<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <a href="index.php" class="logo">Storebook</a>
            </div>
        </div>
    </header>

    <main style="padding: 80px 0;">
        <div class="container">
            <h1 style="text-align: center; margin-bottom: 3rem;">Jelajahi Koleksi Buku Kami</h1>

            <div class="filter-bar">
                <form action="jelajahi.php" method="GET" class="filter-form">
                    <div class="filter-group">
                        <label for="kategori">Filter Berdasarkan Kategori</label>
                        <select name="kategori" id="kategori" class="filter-select">
                            <option value="0">Semua Kategori</option>
                            <?php while ($kategori = mysqli_fetch_assoc($result_kategori)) : ?>
                                <option value="<?php echo $kategori['id_kategori']; ?>" <?php if ($filter_kategori == $kategori['id_kategori']) echo 'selected'; ?>>
                                    <?php echo htmlspecialchars($kategori['nama_kategori']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label for="sort">Urutkan Berdasarkan</label>
                        <select name="sort" id="sort" class="filter-select">
                            <option value="terbaru" <?php if ($sort_order == 'terbaru') echo 'selected'; ?>>Terbaru</option>
                            <option value="populer" <?php if ($sort_order == 'populer') echo 'selected'; ?>>Terpopuler</option>
                            <option value="harga_asc" <?php if ($sort_order == 'harga_asc') echo 'selected'; ?>>Harga Terendah</option>
                            <option value="harga_desc" <?php if ($sort_order == 'harga_desc') echo 'selected'; ?>>Harga Tertinggi</option>
                        </select>
                    </div>
                    <button type="submit" class="filter-btn">Terapkan</button>
                </form>
            </div>

            <div class="book-grid">
                <?php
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
                    echo "<p style='grid-column: 1 / -1; text-align: center;'>Tidak ada buku yang ditemukan sesuai filter.</p>";
                }
                ?>
            </div>
        </div>
    </main>

</body>

</html>