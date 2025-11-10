<?php
// cart_action.php (Versi Disempurnakan dengan Validasi Stok)
session_start();
require 'koneksi.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// FUNGSI UNTUK MENAMBAH ITEM
if (isset($_POST['action']) && $_POST['action'] == 'add') {
    $id_buku = (int)$_POST['id_buku'];
    $kuantitas_diminta = (int)$_POST['kuantitas'];

    if ($id_buku > 0 && $kuantitas_diminta > 0) {
        // --- MULAI BLOK VALIDASI STOK ---
        $stmt = mysqli_prepare($koneksi, "SELECT stok FROM buku WHERE id_buku = ?");
        mysqli_stmt_bind_param($stmt, "i", $id_buku);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $buku = mysqli_fetch_assoc($result);

        if ($buku) {
            $stok_tersedia = $buku['stok'];
            $kuantitas_di_keranjang = isset($_SESSION['cart'][$id_buku]) ? $_SESSION['cart'][$id_buku] : 0;

            // Cek apakah stok mencukupi
            if ($stok_tersedia >= ($kuantitas_di_keranjang + $kuantitas_diminta)) {
                // Jika stok cukup, tambahkan ke keranjang
                $_SESSION['cart'][$id_buku] = $kuantitas_di_keranjang + $kuantitas_diminta;
            } else {
                // Jika stok tidak cukup, bisa tambahkan notifikasi error
                // Untuk sekarang, kita hanya tidak akan menambahkannya
                // Anda bisa menambahkan session flash message untuk error handling
            }
        }
        // --- AKHIR BLOK VALIDASI STOK ---
    }
    // Arahkan pengguna kembali ke halaman keranjang untuk melihat hasilnya
    header('Location: keranjang.php');
    exit;
}

// FUNGSI UNTUK MEMPERBARUI KUANTITAS
if (isset($_POST['action']) && $_POST['action'] == 'update') {
    if (!empty($_POST['kuantitas'])) {
        foreach ($_POST['kuantitas'] as $id_buku => $kuantitas) {
            $id_buku = (int)$id_buku;
            $kuantitas = (int)$kuantitas;

            if ($kuantitas > 0) {
                // Lakukan validasi stok juga saat update
                $stmt = mysqli_prepare($koneksi, "SELECT stok FROM buku WHERE id_buku = ?");
                mysqli_stmt_bind_param($stmt, "i", $id_buku);
                mysqli_stmt_execute($stmt);
                $result = mysqli_stmt_get_result($stmt);
                $buku = mysqli_fetch_assoc($result);

                if ($buku && $buku['stok'] >= $kuantitas) {
                    $_SESSION['cart'][$id_buku] = $kuantitas;
                } else {
                    // Jika stok kurang dari yang diminta, set ke jumlah stok maksimum
                    $_SESSION['cart'][$id_buku] = $buku['stok'];
                }
            } else {
                unset($_SESSION['cart'][$id_buku]);
            }
        }
    }
    header('Location: keranjang.php');
    exit;
}

// FUNGSI UNTUK MENGHAPUS ITEM
if (isset($_GET['action']) && $_GET['action'] == 'delete') {
    $id_buku = (int)$_GET['id'];
    if (isset($_SESSION['cart'][$id_buku])) {
        unset($_SESSION['cart'][$id_buku]);
    }
    header('Location: keranjang.php');
    exit;
}

// Jika tidak ada aksi yang cocok
header('Location: index.php');
exit;
