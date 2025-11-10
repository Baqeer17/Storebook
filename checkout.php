<?php
session_start();
require 'koneksi.php';

if (empty($_SESSION['cart'])) {
    header('Location: keranjang.php');
    exit;
}

$items_in_cart = $_SESSION['cart'];
$books = [];
$total_harga = 0;
$ids = implode(',', array_keys($items_in_cart));
$query = "SELECT id_buku, judul, harga, gambar_sampul FROM buku WHERE id_buku IN ($ids)";
$result = mysqli_query($koneksi, $query);
while ($row = mysqli_fetch_assoc($result)) {
    $books[$row['id_buku']] = $row;
    $total_harga += $row['harga'] * $items_in_cart[$row['id_buku']];
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Storebook</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #2563eb;
            --primary-dark-blue: #1d4ed8;
            --text-dark: #1e293b;
            --text-light: #64748b;
            /* Menambahkan variabel warna untuk teks lebih terang */
            --background-light: #f8fafc;
            --background-white: #ffffff;
            --border-light: #e5e7eb;
            --shadow-sm: 0 4px 6px -1px rgb(0 0 0 / 0.07);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--background-light);
            color: var(--text-dark);
            margin: 0;
            /* Menghilangkan margin default body */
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
            /* <-- MODIFIKASI: Mengatur jarak antar elemen */
            height: 80px;
        }

        .logo {
            font-size: 24px;
            font-weight: 700;
            text-decoration: none;
            color: var(--primary-dark-blue);
        }

        /* */
        .nav-link {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            /* Jarak antara ikon dan teks */
            text-decoration: none;
            color: var(--text-dark);
            font-weight: 500;
        }

        .nav-link:hover {
            color: var(--primary-blue);
        }

        /* --- AKHIR MODIFIKASI CSS --- */


        .checkout-section {
            padding: 80px 0;
        }

        .checkout-layout {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 2rem;
            align-items: flex-start;
        }

        .form-container,
        .summary-container {
            background: var(--background-white);
            padding: 2.5rem;
            border-radius: 16px;
            box-shadow: var(--shadow-sm);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .form-group input {
            box-sizing: border-box;
            /* Menambahkan ini agar padding tidak merusak layout */
            width: 100%;
            padding: 14px;
            border: 2px solid var(--border-light);
            border-radius: 8px;
            font-size: 16px;
        }

        .summary-item {
            display: flex;
            gap: 1rem;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid var(--border-light);
        }

        .summary-item img {
            width: 60px;
            border-radius: 8px;
        }

        .summary-item-info {
            flex-grow: 1;
        }

        .submit-btn {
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
            font-size: 16px;
        }

        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 2000;
            display: none;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            width: 90%;
            max-width: 420px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            position: relative;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border-light);
            padding-bottom: 1rem;
            margin-bottom: 1rem;
        }

        .close-modal {
            background: none;
            border: none;
            font-size: 28px;
            cursor: pointer;
            color: var(--text-light);
        }

        #paymentFrame {
            width: 100%;
            height: 65vh;
            border: none;
        }
    </style>
</head>

<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <a href="keranjang.php" class="nav-link">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z" />
                    </svg>
                    <span>Kembali</span>
                </a>
                <a href="index.php" class="logo">Storebook</a>
            </div>
        </div>
    </header>

    <main>
        <section class="checkout-section">
            <div class="container">
                <form id="checkoutForm">
                    <div class="checkout-layout">
                        <div class="form-container">
                            <h2 style="margin-bottom: 2rem;">Detail Pengiriman</h2>
                            <div class="form-group">
                                <label for="customer_name">Nama Lengkap</label>
                                <input type="text" id="customer_name" name="customer_name" required>
                            </div>
                            <div class="form-group">
                                <label for="customer_email">Email</label>
                                <input type="email" id="customer_email" name="customer_email" required>
                            </div>
                            <div class="form-group">
                                <label for="customer_phone">Nomor Telepon</label>
                                <input type="tel" id="customer_phone" name="customer_phone" required>
                            </div>
                        </div>
                        <div class="summary-container">
                            <h2 style="margin-bottom: 1.5rem;">Ringkasan Pesanan</h2>
                            <?php foreach ($items_in_cart as $id => $kuantitas) : $book = $books[$id]; ?>
                                <div class="summary-item">
                                    <img src="assets/images/<?php echo htmlspecialchars($book['gambar_sampul']); ?>" alt="">
                                    <div class="summary-item-info">
                                        <p style="font-weight: 600;"><?php echo htmlspecialchars($book['judul']); ?></p>
                                        <p style="font-size: 14px; color: var(--text-light);"><?php echo $kuantitas; ?> x Rp <?php echo number_format($book['harga']); ?></p>
                                    </div>
                                    <p style="font-weight: 600;">Rp <?php echo number_format($book['harga'] * $kuantitas); ?></p>
                                </div>
                            <?php endforeach; ?>
                            <div style="border-top: 1px solid var(--border-light); padding-top: 1.5rem; margin-top: 1.5rem; font-weight: 600;">
                                <div style="display: flex; justify-content: space-between; font-size: 20px;"><span>Total</span><span>Rp <?php echo number_format($total_harga); ?></span></div>
                            </div>
                            <button type="submit" class="submit-btn" style="margin-top: 2rem;">Buat Pesanan & Bayar</button>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </main>

    <div class="modal-overlay" id="paymentModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 style="font-weight: 600;">Selesaikan Pembayaran</h3>
                <button class="close-modal" id="closeModalBtn">&times;</button>
            </div>
            <iframe id="paymentFrame" src="" title="Jendela Pembayaran"></iframe>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const checkoutForm = document.getElementById('checkoutForm');
            const paymentModal = document.getElementById('paymentModal');
            const paymentFrame = document.getElementById('paymentFrame');
            const closeModalBtn = document.getElementById('closeModalBtn');

            checkoutForm.addEventListener('submit', function(event) {
                event.preventDefault();

                const submitButton = this.querySelector('.submit-btn');
                submitButton.textContent = 'Memproses...';
                submitButton.disabled = true;

                fetch('proses_checkout.php', {
                        method: 'POST',
                        body: new FormData(checkoutForm)
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            paymentFrame.src = data.checkout_url;
                            paymentModal.style.display = 'flex';
                        } else {
                            alert('Error: ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Fetch Error:', error);
                        alert('Terjadi kesalahan. Silakan coba lagi.');
                    })
                    .finally(() => {
                        submitButton.textContent = 'Buat Pesanan & Bayar';
                        submitButton.disabled = false;
                    });
            });

            const closeModal = () => {
                paymentModal.style.display = 'none';
                paymentFrame.src = '';
                window.location.href = 'index.php'; // Atau halaman status pesanan
            };

            closeModalBtn.addEventListener('click', closeModal);
            paymentModal.addEventListener('click', (event) => {
                if (event.target === paymentModal) {
                    closeModal();
                }
            });
        });
    </script>
</body>

</html>