<?php
// 1. Panggil file koneksi
require 'koneksi.php';

// 2. Ambil ID dari URL dan pastikan itu adalah angka
$id_buku = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// 3. Jika ID tidak valid, alihkan ke homepage
if ($id_buku <= 0) {
    header("Location: index.php");
    exit;
}

// 4. Query aman menggunakan prepared statement untuk mengambil data buku & kategori
$query = "SELECT buku.*, kategori.nama_kategori 
          FROM buku 
          JOIN kategori ON buku.id_kategori = kategori.id_kategori
          WHERE buku.id_buku = ?";

$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id_buku);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$buku = mysqli_fetch_assoc($result);

// 5. Jika buku dengan ID tersebut tidak ada
if (!$buku) {
    // Tampilkan pesan sederhana dan hentikan script
    die("Buku tidak ditemukan.");
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=1000, initial-scale=1.0" />
    <title><?php echo htmlspecialchars($buku['judul']); ?> - Storebook</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Salin-tempel seluruh blok <style> dari file detail-produk.html Anda sebelumnya ke sini */
        :root {
            --primary-blue: #2563eb;
            --primary-dark-blue: #1d4ed8;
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

        .header {
            background: var(--background-white);
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: var(--shadow-sm);
            border-bottom: 1px solid var(--border-light);
        }

        .header-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 2rem;
            height: 80px;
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

        .search-container {
            flex: 1;
            max-width: 500px;
            position: relative;
        }

        .search-box {
            width: 100%;
            padding: 12px 50px 12px 20px;
            border: 2px solid var(--border-light);
            border-radius: 999px;
            font-size: 16px;
            outline: none;
            transition: all 0.3s;
        }

        .search-box:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px var(--secondary-blue);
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
            transition: background-color 0.3s;
        }

        .search-btn:hover {
            background-color: var(--primary-dark-blue);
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
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .action-btn:hover {
            color: var(--primary-blue);
        }

        .action-btn.primary {
            background-color: var(--primary-blue);
            color: white;
        }

        .action-btn.primary:hover {
            background-color: var(--primary-dark-blue);
            color: white;
        }

        .product-detail-section {
            padding: 60px 0;
        }

        .product-layout {
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            gap: 50px;
            background-color: #ffffff;
            padding: 40px;
            border-radius: 16px;
        }

        .product-image-container img {
            width: 100%;
            height: auto;
            border-radius: 12px;
            box-shadow: var(--shadow-lg);
        }

        .product-info h1 {
            font-size: 36px;
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: 8px;
        }

        .product-info .author {
            font-size: 18px;
            color: var(--text-light);
            margin-bottom: 24px;
        }

        .product-info .author span {
            color: var(--primary-blue);
            font-weight: 500;
        }

        .product-price {
            font-size: 32px;
            font-weight: 700;
            color: var(--primary-dark-blue);
            margin-bottom: 24px;
        }

        .action-group {
            display: flex;
            gap: 16px;
            margin-bottom: 32px;
        }

        .quantity-selector {
            display: flex;
            align-items: center;
            border: 2px solid var(--border-light);
            border-radius: 8px;
        }

        .quantity-selector button {
            background: none;
            border: none;
            font-size: 20px;
            font-weight: 600;
            padding: 12px 16px;
            cursor: pointer;
            color: var(--text-light);
        }

        .quantity-selector input {
            width: 50px;
            text-align: center;
            border: none;
            font-size: 16px;
            font-weight: 600;
            outline: none;
        }

        .add-to-cart-btn {
            flex-grow: 1;
            background: var(--primary-blue);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 16px;
        }

        .add-to-cart-btn:hover {
            background: var(--primary-dark-blue);
            transform: translateY(-2px);
        }

        .product-meta {
            border-top: 1px solid var(--border-light);
            padding-top: 24px;
        }

        .product-meta p {
            margin-bottom: 8px;
            color: var(--text-light);
        }

        .product-meta span {
            color: var(--text-dark);
            font-weight: 500;
        }

        .product-description {
            margin-top: 60px;
        }

        .product-description h2 {
            font-size: 24px;
            margin-bottom: 16px;
            border-bottom: 2px solid var(--primary-blue);
            padding-bottom: 8px;
            display: inline-block;
        }

        .product-description p {
            color: var(--text-light);
        }

        /* Rating Summary Section */
        .rating-summary-section {
            padding: 60px 0;
            background-color: #f8f9fa;
        }

        .section-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 30px;
            text-align: center;
            color: var(--primary-dark-blue);
        }

        .rating-summary-container {
            max-width: 800px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 200px 1fr;
            gap: 3rem;
            padding: 2rem;
            background-color: white;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .rating-overall {
            text-align: center;
            padding: 1rem;
        }

        .rating-number {
            font-size: 3.5rem;
            font-weight: 700;
            color: var(--primary-dark-blue);
            line-height: 1;
            margin-bottom: 0.5rem;
        }

        .rating-stars-large {
            color: #ffca08;
            font-size: 1.5rem;
            margin: 0.5rem 0;
        }

        .total-reviews {
            color: #666;
            font-size: 0.9rem;
            margin-top: 0.5rem;
        }

        .rating-breakdown {
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
            justify-content: center;
        }

        .rating-row {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .rating-row-label {
            color: #ffca08;
            font-size: 1rem;
            min-width: 60px;
            display: flex;
            align-items: center;
            gap: 0.3rem;
            font-weight: 500;
        }

        .rating-bar-container {
            flex: 1;
            height: 12px;
            background-color: #e0e0e0;
            border-radius: 6px;
            overflow: hidden;
        }

        .rating-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, #ffca08, #ffa500);
            transition: width 0.5s ease;
            border-radius: 6px;
        }

        .rating-count {
            min-width: 50px;
            text-align: right;
            color: #666;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .btn-review {
            background: var(--primary-blue);
            color: white;
            border: none;
            padding: 14px 32px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-review:hover {
            background: var(--primary-dark-blue);
            transform: translateY(-2px);
        }

        /* Reviews List */
        .reviews-list {
            max-width: 800px;
            margin: 3rem auto 0;
        }

        .reviews-list h3 {
            font-size: 22px;
            margin-bottom: 1.5rem;
            color: var(--primary-dark-blue);
        }

        .review-card {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 1rem;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
        }

        .review-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.8rem;
        }

        .reviewer-name {
            font-weight: 600;
            color: var(--primary-dark-blue);
            font-size: 16px;
        }

        .review-stars {
            color: #ffca08;
            font-size: 1rem;
        }

        .review-text {
            color: #555;
            line-height: 1.6;
            font-size: 15px;
        }

        .review-date {
            color: #999;
            font-size: 13px;
            margin-top: 0.5rem;
        }

        /* Modal */
        .review-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            z-index: 2000;
            justify-content: center;
            align-items: center;
            padding: 1rem;
        }

        .modal-content {
            background: white;
            padding: 2.5rem;
            border-radius: 16px;
            width: 100%;
            max-width: 500px;
            position: relative;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }

        .close-button {
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 2rem;
            font-weight: bold;
            color: #aaa;
            cursor: pointer;
        }

        .close-button:hover {
            color: #333;
        }

        .modal-content h2 {
            margin-bottom: 1.5rem;
            text-align: center;
            color: var(--primary-dark-blue);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--primary-dark-blue);
            font-weight: 500;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            font-family: inherit;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary-blue);
        }

        .form-group textarea {
            resize: vertical;
        }

        .star-rating {
            display: flex;
            flex-direction: row-reverse;
            justify-content: center;
            gap: 5px;
            margin: 1rem 0;
        }

        .star-rating input[type="radio"] {
            display: none;
        }

        .star-rating label {
            font-size: 2.5rem;
            color: #ccc;
            cursor: pointer;
            transition: color 0.2s;
        }

        .star-rating label:hover,
        .star-rating label:hover~label {
            color: #ffca08;
        }

        .star-rating input[type="radio"]:checked~label {
            color: #ffca08;
        }

        .btn-submit {
            width: 100%;
            background: var(--primary-blue);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-submit:hover {
            background: var(--primary-dark-blue);
        }

        @media (max-width: 768px) {
            .rating-summary-container {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .modal-content {
                padding: 1.5rem;
            }
        }

        @media (max-width: 768px) {
            .product-layout {
                grid-template-columns: 1fr;
            }

            .product-info h1 {
                font-size: 28px;
            }

            .action-group {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <a href="index.php" class="logo">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                    </svg>
                    Storebook
                </a>
                <div class="search-container">
                    <input type="text" class="search-box" placeholder="Cari judul atau penulis...">
                    <button class="search-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </button>
                </div>
                <div class="header-actions">
                    <a href="index.php" class="action-btn primary">Beranda</a>
                </div>
            </div>
        </div>
    </header>

    <main>
        <section class="product-detail-section">
            <div class="container">
                <div class="product-layout">
                    <div class="product-image-container">
                        <img src="assets/images/<?php echo htmlspecialchars($buku['gambar_sampul']); ?>" alt="<?php echo htmlspecialchars($buku['judul']); ?>">
                    </div>
                    <div class="product-info">
                        <h1><?php echo htmlspecialchars($buku['judul']); ?></h1>
                        <p class="author">oleh <span><?php echo htmlspecialchars($buku['penulis']); ?></span></p>
                        <p class="product-price">Rp <?php echo number_format($buku['harga']); ?></p>
                        <form action="cart_action.php" method="POST">
                            <input type="hidden" name="id_buku" value="<?php echo $buku['id_buku']; ?>">
                            <input type="hidden" name="action" value="add">

                            <div class="action-group">
                                <div class="quantity-selector">
                                    <button type="button" onclick="changeQuantity(-1)">-</button>
                                    <input type="text" id="quantity" name="kuantitas" value="1" readonly>
                                    <button type="button" onclick="changeQuantity(1)">+</button>
                                </div>
                                <button type="submit" class="add-to-cart-btn">Tambah ke Keranjang</button>
                            </div>
                        </form>
                        <div class="product-meta">
                            <p>Stok: <span><?php echo ($buku['stok'] > 0) ? $buku['stok'] . ' Tersedia' : 'Habis'; ?></span></p>
                            <p>Kategori: <span><?php echo htmlspecialchars($buku['nama_kategori']); ?></span></p>
                            <p>Penerbit: <span><?php echo htmlspecialchars($buku['penerbit']); ?></span></p>
                        </div>
                    </div>
                </div>
                <div class="product-description">
                    <h2>Deskripsi Buku</h2>
                    <p><?php echo nl2br(htmlspecialchars($buku['deskripsi'])); ?></p>
                </div>
            </div>
        </section>
        <!-- Rating Summary Section -->
        <section class="rating-summary-section">
            <div class="container">
                <h2 class="section-title">Rating & Ulasan</h2>
                <div class="rating-summary-container">
                    <div class="rating-overall">
                        <div class="rating-number" id="avgRating">0.0</div>
                        <div class="rating-stars-large" id="avgStars">☆☆☆☆☆</div>
                        <div class="total-reviews" id="totalReviews">0 ulasan</div>
                    </div>

                    <div class="rating-breakdown" id="ratingBreakdown">
                        <!-- Akan diisi JavaScript -->
                    </div>
                </div>

                <!-- Tombol Beri Ulasan -->
                <div style="text-align: center; margin-top: 2rem;">
                    <button class="btn-review" onclick="showReviewModal()">✍️ Tulis Ulasan</button>
                </div>

                <!-- Daftar Ulasan -->
                <div class="reviews-list" id="reviewsList">
                    <h3>Ulasan Pembaca</h3>
                    <div id="reviewsContainer"></div>
                </div>
            </div>
        </section>

        <!-- Modal Review -->
        <div class="review-modal" id="reviewModal">
            <div class="modal-content">
                <span class="close-button" onclick="closeReviewModal()">&times;</span>
                <h2>Tulis Ulasan Anda</h2>
                <form id="reviewForm">
                    <input type="hidden" name="id_buku" value="<?php echo $id_buku; ?>">
                    <div class="form-group">
                        <label for="reviewerName">Nama Anda</label>
                        <input type="text" id="reviewerName" name="reviewer_name" required>
                    </div>
                    <div class="form-group">
                        <label for="reviewText">Ulasan Anda</label>
                        <textarea id="reviewText" name="review_text" rows="5" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Rating Anda</label>
                        <div class="star-rating">
                            <input type="radio" id="star5" name="rating" value="5" required>
                            <label for="star5">★</label>
                            <input type="radio" id="star4" name="rating" value="4">
                            <label for="star4">★</label>
                            <input type="radio" id="star3" name="rating" value="3">
                            <label for="star3">★</label>
                            <input type="radio" id="star2" name="rating" value="2">
                            <label for="star2">★</label>
                            <input type="radio" id="star1" name="rating" value="1">
                            <label for="star1">★</label>
                        </div>
                    </div>
                    <button type="submit" class="btn-submit">Kirim Ulasan</button>
                </form>
            </div>
        </div>
    </main>

    <script>
        function changeQuantity(amount) {
            const quantityInput = document.getElementById('quantity');
            let currentValue = parseInt(quantityInput.value) + amount;
            if (currentValue < 1) currentValue = 1;
            quantityInput.value = currentValue;
        }
        const idBuku = <?php echo $id_buku; ?>;
        let reviewsData = [];

        function generateStars(rating, filled = '★', empty = '☆') {
            let stars = '';
            for (let i = 1; i <= 5; i++) {
                stars += i <= rating ? filled : empty;
            }
            return stars;
        }

        function calculateRatingStats(reviews) {
            if (reviews.length === 0) {
                return {
                    average: 0,
                    total: 0,
                    breakdown: [0, 0, 0, 0, 0]
                };
            }

            const breakdown = [0, 0, 0, 0, 0];
            let totalRating = 0;

            reviews.forEach(review => {
                const rating = parseInt(review.rating);
                breakdown[rating - 1]++;
                totalRating += rating;
            });

            return {
                average: (totalRating / reviews.length).toFixed(1),
                total: reviews.length,
                breakdown: breakdown.reverse()
            };
        }

        function updateRatingSummary(stats) {
            document.getElementById('avgRating').textContent = stats.average;
            document.getElementById('avgStars').textContent = generateStars(Math.round(stats.average));
            document.getElementById('totalReviews').textContent = `${stats.total} ulasan`;

            const breakdownContainer = document.getElementById('ratingBreakdown');
            breakdownContainer.innerHTML = '';

            stats.breakdown.forEach((count, index) => {
                const starLevel = 5 - index;
                const percentage = stats.total > 0 ? (count / stats.total) * 100 : 0;

                const row = document.createElement('div');
                row.className = 'rating-row';
                row.innerHTML = `
            <div class="rating-row-label">
                <span>${starLevel}</span>
                <span>★</span>
            </div>
            <div class="rating-bar-container">
                <div class="rating-bar-fill" style="width: ${percentage}%"></div>
            </div>
            <div class="rating-count">${count}</div>
        `;
                breakdownContainer.appendChild(row);
            });
        }

        function formatDate(dateString) {
            const options = {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            };
            return new Date(dateString).toLocaleDateString('id-ID', options);
        }

        function displayReviews(reviews) {
            const container = document.getElementById('reviewsContainer');
            container.innerHTML = '';

            if (reviews.length === 0) {
                container.innerHTML = '<p style="text-align: center; color: #666;">Belum ada ulasan untuk buku ini</p>';
                return;
            }

            reviews.forEach(review => {
                const card = document.createElement('div');
                card.className = 'review-card';
                card.innerHTML = `
            <div class="review-header">
                <span class="reviewer-name">${review.reviewer_name}</span>
                <span class="review-stars">${generateStars(review.rating)}</span>
            </div>
            <p class="review-text">${review.review_text}</p>
            <p class="review-date">${formatDate(review.created_at)}</p>
        `;
                container.appendChild(card);
            });
        }

        async function fetchReviews() {
            try {
                const response = await fetch(`fetch_book_reviews.php?id_buku=${idBuku}`);
                reviewsData = await response.json();

                const stats = calculateRatingStats(reviewsData);
                updateRatingSummary(stats);
                displayReviews(reviewsData);
            } catch (error) {
                console.error('Error:', error);
            }
        }

        function showReviewModal() {
            document.getElementById('reviewModal').style.display = 'flex';
        }

        function closeReviewModal() {
            document.getElementById('reviewModal').style.display = 'none';
        }

        window.onclick = function(event) {
            const modal = document.getElementById('reviewModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        };

        document.getElementById('reviewForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const formData = new FormData(this);

            try {
                const response = await fetch('submit_book_review.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();

                if (result.status === 'success') {
                    alert('Ulasan berhasil dikirim!');
                    this.reset();
                    closeReviewModal();
                    fetchReviews();
                } else {
                    alert('Gagal mengirim ulasan: ' + result.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan');
            }
        });

        document.addEventListener('DOMContentLoaded', fetchReviews);
    </script>
</body>

</html>