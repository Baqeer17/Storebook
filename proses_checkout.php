<?php
// proses_checkout.php (Versi Diperbaiki dan Disempurnakan)
session_start();
require 'koneksi.php';

// Atur header untuk respons JSON
header('Content-Type: application/json');

// =================================================================
// Validasi Awal
// =================================================================
if (empty($_SESSION['cart']) || !isset($_POST['customer_name'])) {
    echo json_encode(['success' => false, 'message' => 'Keranjang kosong atau data pelanggan tidak lengkap.']);
    exit;
}

// =================================================================
// Konfigurasi Tripay (Ganti dengan data Anda)
// =================================================================
$apiKey       = 'DEV-T2669e4jJhjnj2sWf7YAVO1jQNz5fxb56oT9p1BC'; // Ganti dengan API Key Sandbox/Live Anda
$privateKey   = '7g99u-QR4h4-p86pn-qQY24-gTjY7'; // Ganti dengan Private Key Sandbox/Live Anda
$merchantCode = 'T24376'; // Ganti dengan Kode Merchant Anda
$merchantRef  = 'INV-' . time();

// =================================================================
// PERBAIKAN 1: Validasi Stok & Hitung Ulang Total Belanja dari Database
// =================================================================
$total_belanja = 0;
$order_items_for_db = []; // Menyimpan item untuk dimasukkan ke detail_pesanan
$items_in_cart = $_SESSION['cart'];

// Bangun placeholder (tanda tanya) untuk query IN (...) yang aman
$placeholders = str_repeat('?,', count($items_in_cart) - 1) . '?';
$stmt_books = mysqli_prepare($koneksi, "SELECT id_buku, judul, harga, stok FROM buku WHERE id_buku IN ($placeholders)");

// Bind parameter secara dinamis
$types = str_repeat('i', count($items_in_cart));
$params = array_keys($items_in_cart);
mysqli_stmt_bind_param($stmt_books, $types, ...$params);
mysqli_stmt_execute($stmt_books);
$result_books = mysqli_stmt_get_result($stmt_books);

$books_from_db = [];
while ($book = mysqli_fetch_assoc($result_books)) {
    $books_from_db[$book['id_buku']] = $book;
}

// Loop melalui keranjang untuk validasi dan kalkulasi
foreach ($items_in_cart as $id_buku => $kuantitas) {
    // Pastikan buku ada di database
    if (!isset($books_from_db[$id_buku])) {
        echo json_encode(['success' => false, 'message' => 'Ditemukan produk tidak valid di keranjang.']);
        exit;
    }

    $book_data = $books_from_db[$id_buku];

    // Validasi stok
    if ($book_data['stok'] < $kuantitas) {
        echo json_encode(['success' => false, 'message' => 'Stok untuk buku "' . htmlspecialchars($book_data['judul']) . '" tidak mencukupi.']);
        exit;
    }

    // Hitung total belanja berdasarkan harga dari DB
    $total_belanja += $book_data['harga'] * $kuantitas;

    // Siapkan data untuk tabel detail_pesanan
    $order_items_for_db[] = [
        'id_buku' => $id_buku,
        'kuantitas' => $kuantitas,
        'harga_saat_beli' => $book_data['harga']
    ];
}


// Ambil data pelanggan dari POST
$customerName  = htmlspecialchars($_POST['customer_name']);
$customerEmail = filter_var($_POST['customer_email'], FILTER_VALIDATE_EMAIL);
$customerPhone = htmlspecialchars($_POST['customer_phone']);

// =================================================================
// PERBAIKAN 2: Simpan Pesanan ke Database
// =================================================================
mysqli_begin_transaction($koneksi);
try {
    // Masukkan data ke tabel `pesanan`
    $query_pesanan = "INSERT INTO pesanan (merchant_ref, nama_pelanggan, email_pelanggan, telepon_pelanggan, total_harga, status_pembayaran) VALUES (?, ?, ?, ?, ?, 'UNPAID')";
    $stmt_pesanan = mysqli_prepare($koneksi, $query_pesanan);
    mysqli_stmt_bind_param($stmt_pesanan, "ssssi", $merchantRef, $customerName, $customerEmail, $customerPhone, $total_belanja);
    mysqli_stmt_execute($stmt_pesanan);
    $id_pesanan_baru = mysqli_insert_id($koneksi);

    // Masukkan data ke tabel `detail_pesanan`
    $query_detail = "INSERT INTO detail_pesanan (id_pesanan, id_buku, kuantitas, harga_saat_beli) VALUES (?, ?, ?, ?)";
    $stmt_detail = mysqli_prepare($koneksi, $query_detail);
    foreach ($order_items_for_db as $item) {
        mysqli_stmt_bind_param($stmt_detail, "iiii", $id_pesanan_baru, $item['id_buku'], $item['kuantitas'], $item['harga_saat_beli']);
        mysqli_stmt_execute($stmt_detail);
    }

    // Jika semua berhasil, simpan perubahan
    mysqli_commit($koneksi);
} catch (mysqli_sql_exception $exception) {
    // Jika ada error, batalkan semua
    mysqli_rollback($koneksi);
    echo json_encode(['success' => false, 'message' => 'Gagal menyimpan pesanan ke database: ' . $exception->getMessage()]);
    exit;
}

// =================================================================
// Kirim Permintaan ke Tripay
// =================================================================
$data = [
    'method'         => 'QRIS',
    'merchant_ref'   => $merchantRef,
    'amount'         => $total_belanja,
    'customer_name'  => $customerName,
    'customer_email' => $customerEmail,
    'customer_phone' => $customerPhone,
    'order_items'    => [['sku' => 'STOREBOOK_PRODUCT', 'name' => 'Pembelian Buku', 'price' => $total_belanja, 'quantity' => 1]],
    'expired_time'   => (time() + (24 * 60 * 60)),
    'signature'      => hash_hmac('sha256', $merchantCode . $merchantRef . $total_belanja, $privateKey)
];

$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_FRESH_CONNECT  => true,
    // PERBAIKAN 3: Gunakan URL Sandbox untuk development
    CURLOPT_URL            => 'https://tripay.co.id/api-sandbox/transaction/create',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HEADER         => false,
    CURLOPT_HTTPHEADER     => ['Authorization: Bearer ' . $apiKey],
    CURLOPT_FAILONERROR    => false,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => http_build_query($data)
]);
$response = curl_exec($curl);
$error = curl_error($curl);
curl_close($curl);

$response_data = json_decode($response, true);

// =================================================================
// Proses Respons dari Tripay
// =================================================================
if (isset($response_data['success']) && $response_data['success'] == true) {
    // PERBAIKAN 4: Simpan URL Checkout ke DB & kosongkan keranjang
    $checkout_url = $response_data['data']['checkout_url'];
    $stmt_update = mysqli_prepare($koneksi, "UPDATE pesanan SET checkout_url = ? WHERE merchant_ref = ?");
    mysqli_stmt_bind_param($stmt_update, "ss", $checkout_url, $merchantRef);
    mysqli_stmt_execute($stmt_update);

    // Kosongkan keranjang HANYA jika semua proses sebelumnya berhasil
    unset($_SESSION['cart']);

    // Kirim URL kembali ke frontend
    echo json_encode(['success' => true, 'checkout_url' => $checkout_url]);
} else {
    // Kirim pesan error jika gagal membuat transaksi
    echo json_encode(['success' => false, 'message' => $response_data['message'] ?? 'Gagal membuat transaksi: ' . $error]);
}
exit;
