<?php
// callback.php
// File ini berfungsi sebagai webhook untuk menerima notifikasi pembayaran dari Tripay.

require 'koneksi.php';

// --- GANTI DENGAN PRIVATE KEY ASLI ANDA ---
// Pastikan ini sama dengan yang Anda gunakan di proses_checkout.php
$privateKey = '7g99u-QR4h4-p86pn-qQY24-gTjY7'; // Ganti dengan Private Key Sandbox/Live Anda

// Ambil callback signature dari header
$callbackSignature = isset($_SERVER['HTTP_X_CALLBACK_SIGNATURE']) ? $_SERVER['HTTP_X_CALLBACK_SIGNATURE'] : '';

// Ambil data JSON dari body request
$json = file_get_contents("php://input");

// Validasi signature untuk memastikan notifikasi ini asli dari Tripay
$signature = hash_hmac('sha256', $json, $privateKey);
if ($callbackSignature !== $signature) {
    // Hentikan proses jika signature tidak valid, kirim respons error
    http_response_code(403);
    die("Invalid signature");
}

$data = json_decode($json, true);
$event = isset($_SERVER['HTTP_X_CALLBACK_EVENT']) ? $_SERVER['HTTP_X_CALLBACK_EVENT'] : '';

// Pastikan event-nya adalah 'payment_status'
if ($event === 'payment_status') {
    // Proses hanya jika status pembayaran adalah 'PAID' (berhasil dibayar)
    if (isset($data['status']) && $data['status'] === 'PAID') {
        $merchantRef = $data['merchant_ref'];

        // Gunakan transaksi database untuk memastikan semua query berhasil
        mysqli_begin_transaction($koneksi);
        try {
            // 1. Update status pesanan di tabel `pesanan` menjadi 'PAID'
            // Tambahkan `status_pembayaran = 'UNPAID'` untuk mencegah callback diproses dua kali
            $stmt_update_order = mysqli_prepare($koneksi, "UPDATE pesanan SET status_pembayaran = 'PAID' WHERE merchant_ref = ? AND status_pembayaran = 'UNPAID'");
            mysqli_stmt_bind_param($stmt_update_order, "s", $merchantRef);
            mysqli_stmt_execute($stmt_update_order);

            // 2. Ambil detail pesanan (buku apa saja dan berapa jumlahnya)
            $stmt_get_details = mysqli_prepare($koneksi, "SELECT d.id_buku, d.kuantitas FROM detail_pesanan d JOIN pesanan p ON d.id_pesanan = p.id_pesanan WHERE p.merchant_ref = ?");
            mysqli_stmt_bind_param($stmt_get_details, "s", $merchantRef);
            mysqli_stmt_execute($stmt_get_details);
            $result_details = mysqli_stmt_get_result($stmt_get_details);

            // 3. Kurangi stok untuk setiap buku yang terjual
            $stmt_update_stock = mysqli_prepare($koneksi, "UPDATE buku SET stok = stok - ? WHERE id_buku = ?");
            while ($item = mysqli_fetch_assoc($result_details)) {
                mysqli_stmt_bind_param($stmt_update_stock, "ii", $item['kuantitas'], $item['id_buku']);
                mysqli_stmt_execute($stmt_update_stock);
            }

            // Jika semua query berhasil, simpan perubahan secara permanen
            mysqli_commit($koneksi);

            // Kirim respons sukses ke Tripay
            echo json_encode(['success' => true]);
        } catch (mysqli_sql_exception $exception) {
            // Jika terjadi error, batalkan semua perubahan
            mysqli_rollback($koneksi);
            http_response_code(500); // Kirim kode error server
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $exception->getMessage()]);
        }
    } else {
        // Jika status bukan PAID (misal: FAILED atau EXPIRED), kita abaikan saja untuk saat ini
        // Tapi tetap kirim respons sukses agar Tripay berhenti mengirim callback
        echo json_encode(['success' => true, 'message' => 'Status not PAID, ignored.']);
    }
} else {
    // Jika event tidak sesuai
    http_response_code(400); // Bad Request
    echo json_encode(['success' => false, 'message' => 'Invalid event']);
}
exit;
