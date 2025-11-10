<?php
session_start();
require 'koneksi.php';

$items_in_cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$books = [];
$total_harga = 0;

if (!empty($items_in_cart)) {
    $ids = implode(',', array_keys($items_in_cart));
    $query = "SELECT id_buku, judul, penulis, harga, gambar_sampul FROM buku WHERE id_buku IN ($ids)";
    $result = mysqli_query($koneksi, $query);
    while ($row = mysqli_fetch_assoc($result)) {
        $books[$row['id_buku']] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - Storebook</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #2563eb;
            --primary-dark-blue: #1d4ed8;
            --text-dark: #1e293b;
            --text-light: #64748b;
            --background-light: #f8fafc;
            --background-white: #ffffff;
            --border-light: #e5e7eb;
            --shadow-sm: 0 4px 6px -1px rgb(0 0 0 / 0.07);
            --danger-red: #ef4444;
            --danger-dark-red: #dc2626;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--background-light);
            margin: 0;
            padding: 0;
            box-sizing: border-box;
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
        }

        .action-btn.primary {
            background-color: var(--primary-blue);
            color: white;
        }

        .cart-section {
            padding: 80px 0;
        }

        .cart-container {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
            align-items: flex-start;
        }

        .cart-items {
            background: var(--background-white);
            padding: 2rem;
            border-radius: 16px;
            box-shadow: var(--shadow-sm);
        }

        .cart-table {
            width: 100%;
            border-collapse: collapse;
        }

        .cart-table th,
        .cart-table td {
            padding: 1.5rem 0;
            border-bottom: 1px solid var(--border-light);
            text-align: left;
            vertical-align: middle;
        }

        .cart-table th:first-child,
        .cart-table td:first-child {
            padding-left: 0;
        }

        .cart-table th:last-child,
        .cart-table td:last-child {
            padding-right: 0;
        }

        .product-item {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .product-item img {
            width: 80px;
            height: auto;
            border-radius: 8px;
        }

        .product-item a {
            text-decoration: none;
            color: var(--text-dark);
            font-weight: 600;
        }

        .quantity-input {
            width: 60px;
            padding: 8px;
            text-align: center;
            border: 2px solid var(--border-light);
            border-radius: 8px;
        }

        .remove-btn {
            color: var(--danger-red);
            text-decoration: none;
            font-weight: 500;
            cursor: pointer;
        }

        .cart-actions {
            margin-top: 1.5rem;
            display: flex;
            justify-content: flex-end;
        }

        .update-btn {
            background-color: #f1f5f9;
            color: var(--text-dark);
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
        }

        .cart-summary {
            background: var(--background-white);
            padding: 2rem;
            border-radius: 16px;
            box-shadow: var(--shadow-sm);
            position: sticky;
            top: 120px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
        }

        .summary-total {
            font-size: 20px;
            font-weight: 700;
            border-top: 1px solid var(--border-light);
            padding-top: 1rem;
            margin-top: 1rem;
        }

        .checkout-btn {
            display: block;
            width: 100%;
            background: var(--primary-blue);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            font-size: 16px;
        }

        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: 2000;
            display: none;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            border-radius: 16px;
            padding: 2.5rem;
            width: 90%;
            max-width: 400px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .modal-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .modal-btn {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-cancel {
            background-color: #f1f5f9;
            color: var(--text-dark);
        }

        .btn-confirm {
            background-color: var(--danger-red);
            color: white;
        }

        @media (max-width: 768px) {
            .cart-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <a href="index.php" class="logo">Storebook</a>
                <div class="header-actions">
                    <a href="index.php" class="action-btn">Lanjut Belanja</a>
                    <a href="keranjang.php" class="action-btn primary">Keranjang</a>
                </div>
            </div>
        </div>
    </header>

    <main>
        <section class="cart-section">
            <div class="container">
                <h1 style="font-size: 36px; margin-bottom: 2rem;">Keranjang Belanja</h1>
                <?php if (empty($items_in_cart)): ?>
                    <div style="text-align:center; padding: 4rem; background: var(--background-white); border-radius: 16px;">
                        <h2>Keranjang Anda masih kosong.</h2>
                        <p style="color: var(--text-light); margin-top: 0.5rem; margin-bottom: 2rem;">Ayo temukan buku favoritmu!</p>
                        <a href="index.php" class="checkout-btn" style="display: inline-block; width: auto; padding: 14px 32px;">Mulai Belanja</a>
                    </div>
                <?php else: ?>
                    <form action="cart_action.php" method="POST">
                        <input type="hidden" name="action" value="update">
                        <div class="cart-container">
                            <div class="cart-items">
                                <table class="cart-table">
                                    <thead>
                                        <tr>
                                            <th colspan="2">Produk</th>
                                            <th>Harga</th>
                                            <th>Kuantitas</th>
                                            <th>Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($items_in_cart as $id => $kuantitas):
                                            $book = $books[$id];
                                            $subtotal = $book['harga'] * $kuantitas;
                                            $total_harga += $subtotal;
                                        ?>
                                            <tr>
                                                <td colspan="2">
                                                    <div class="product-item">
                                                        <img src="assets/images/<?php echo htmlspecialchars($book['gambar_sampul']); ?>" alt="<?php echo htmlspecialchars($book['judul']); ?>">
                                                        <div>
                                                            <a href="detail-produk.php?id=<?php echo $id; ?>"><?php echo htmlspecialchars($book['judul']); ?></a>
                                                            <p style="font-size: 14px; color: var(--text-light); margin-bottom: 0.5rem;"><?php echo htmlspecialchars($book['penulis']); ?></p>
                                                            <a class="remove-btn delete-item-btn" href="javascript:void(0);" data-id="<?php echo $id; ?>">Hapus</a>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>Rp <?php echo number_format($book['harga']); ?></td>
                                                <td>
                                                    <input type="number" name="kuantitas[<?php echo $id; ?>]" value="<?php echo $kuantitas; ?>" min="1" class="quantity-input">
                                                </td>
                                                <td>Rp <?php echo number_format($subtotal); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                                <div class="cart-actions">
                                    <button type="submit" class="update-btn">Perbarui Keranjang</button>
                                </div>
                            </div>
                            <div class="cart-summary">
                                <h2>Ringkasan Belanja</h2>
                                <div style="margin-top: 2rem;">
                                    <div class="summary-row"><span>Subtotal</span><span>Rp <?php echo number_format($total_harga); ?></span></div>
                                    <div class="summary-row"><span>Biaya Pengiriman</span><span>Gratis</span></div>
                                    <div class="summary-row summary-total"><span>Total</span><span>Rp <?php echo number_format($total_harga); ?></span></div>
                                    <a href="checkout.php" class="checkout-btn" style="margin-top: 1.5rem;">Lanjutkan ke Pembayaran</a>
                                </div>
                            </div>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <div class="modal-overlay" id="deleteConfirmationModal">
        <div class="modal-content">
            <h3 style="font-size: 24px;">Konfirmasi Hapus</h3>
            <p style="color: var(--text-light); margin-top: 0.5rem;">Apakah Anda yakin ingin menghapus item ini dari keranjang?</p>
            <div class="modal-buttons">
                <button class="modal-btn btn-cancel" id="cancelDeleteBtn">Batal</button>
                <a href="#" class="modal-btn btn-confirm" id="confirmDeleteBtn">Ya, Hapus</a>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const deleteModal = document.getElementById('deleteConfirmationModal');
            const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
            const cancelDeleteBtn = document.getElementById('cancelDeleteBtn');
            const deleteButtons = document.querySelectorAll('.delete-item-btn');

            deleteButtons.forEach(button => {
                button.addEventListener('click', function(event) {
                    event.preventDefault();
                    const bookId = this.getAttribute('data-id');
                    const deleteUrl = `cart_action.php?action=delete&id=${bookId}`;
                    confirmDeleteBtn.href = deleteUrl;
                    deleteModal.style.display = 'flex';
                });
            });

            const closeModal = () => {
                deleteModal.style.display = 'none';
            };

            cancelDeleteBtn.addEventListener('click', closeModal);
            deleteModal.addEventListener('click', (event) => {
                if (event.target === deleteModal) {
                    closeModal();
                }
            });
        });
    </script>
</body>

</html>